import pika
import json

from qr_generator import generate_qr_code



# CONFIGURATION


RABBITMQ_HOST = "localhost"
RABBITMQ_PORT = 5672
RABBITMQ_USER = "admin"
RABBITMQ_PASSWORD = "admin123"

QUEUE_NAME = "patient.queue"
RETRY_QUEUE = "patient.retry"
DLQ_QUEUE = "patient.dlq"

MAX_RETRIES = 3
RETRY_DELAY = 5000  # 5 secondes


# TRAITEMENT DES MESSAGES


def traiter_message(ch, method, properties, body):

    try:
        # 1. Lire le JSON
        message = json.loads(body.decode("utf-8"))

        if not isinstance(message, dict):
            raise ValueError("Le message doit être un objet JSON")

        # 2. Vérifier les champs
        message_id = message.get("messageId")
        patient_id = message.get("patientId")
        action = message.get("action")

        if not isinstance(message_id, str) or not message_id.strip():
            raise ValueError("messageId invalide")

        if type(patient_id) is not int or patient_id <= 0:
            raise ValueError("patientId invalide")

        if action != "GENERATE_QR":
            raise ValueError(f"Action inconnue : {action}")

        # 3. Générer le QR Code
        print(f"\nMessage reçu : {message_id}")
        print(f"Patient ID : {patient_id}")
        print(f"Action : {action}")

        generate_qr_code({"id": patient_id})

        print(f"QR code traité pour le patient {patient_id}")

        # 4. Confirmer le message
        ch.basic_ack(
            delivery_tag=method.delivery_tag
        )

    except (json.JSONDecodeError, KeyError, ValueError) as e:

        # Erreur permanente : direction DLQ
        print(f"Message invalide : {e}")
        print("Envoi vers la DLQ.")

        ch.basic_nack(
            delivery_tag=method.delivery_tag,
            requeue=False
        )

    except Exception as e:

        # Erreur temporaire
        headers = properties.headers or {}
        retry_count = headers.get("x-retry-count", 0)

        if type(retry_count) is not int or retry_count < 0:
            retry_count = 0

        next_attempt = retry_count + 1

        print(f"Erreur temporaire : {e}")
        print(f"Tentative échouée : {next_attempt}/{MAX_RETRIES}")

        if next_attempt >= MAX_RETRIES:

            # Nombre maximal atteint
            print("Nombre maximal atteint.")
            print("Envoi vers la DLQ.")

            ch.basic_nack(
                delivery_tag=method.delivery_tag,
                requeue=False
            )

        else:

            # Préparer le nouveau message
            new_headers = dict(headers)
            new_headers["x-retry-count"] = next_attempt

            new_properties = pika.BasicProperties(
                content_type="application/json",
                delivery_mode=2,
                message_id=properties.message_id,
                headers=new_headers
            )

            try:
                # Republier dans la file de retry
                ch.basic_publish(
                    exchange="",
                    routing_key=RETRY_QUEUE,
                    body=body,
                    properties=new_properties,
                    mandatory=True
                )

                print(
                    f"Message envoyé vers {RETRY_QUEUE} "
                    f"(tentative {next_attempt})"
                )

                # Confirmer l'ancien message
                ch.basic_ack(
                    delivery_tag=method.delivery_tag
                )

            except Exception as publish_error:

                print(f"Erreur de republication : {publish_error}")

                # Ne pas perdre le message original
                ch.basic_nack(
                    delivery_tag=method.delivery_tag,
                    requeue=True
                )



# CONNEXION RABBITMQ


def main():

    credentials = pika.PlainCredentials(
        RABBITMQ_USER,
        RABBITMQ_PASSWORD
    )

    connection = pika.BlockingConnection(
        pika.ConnectionParameters(
            host=RABBITMQ_HOST,
            port=RABBITMQ_PORT,
            credentials=credentials
        )
    )

    channel = connection.channel()

    # File principale
    channel.queue_declare(
        queue=QUEUE_NAME,
        durable=True
    )

    # File de retry :
    # après 5 secondes, le message retourne
    # automatiquement dans patient.queue.
    channel.queue_declare(
        queue=RETRY_QUEUE,
        durable=True,
        arguments={
            "x-message-ttl": RETRY_DELAY,
            "x-dead-letter-exchange": "",
            "x-dead-letter-routing-key": QUEUE_NAME
        }
    )

    # File des messages rejetés
    channel.queue_declare(
        queue=DLQ_QUEUE,
        durable=True
    )

    # Un message à la fois
    channel.basic_qos(
        prefetch_count=1
    )

    channel.basic_consume(
        queue=QUEUE_NAME,
        on_message_callback=traiter_message
    )

    print("===================================")
    print("CONSUMER CONNECTÉ À RABBITMQ")
    print(f"File principale : {QUEUE_NAME}")
    print(f"File de retry   : {RETRY_QUEUE}")
    print(f"File DLQ        : {DLQ_QUEUE}")
    print(f"Maximum essais  : {MAX_RETRIES}")
    print("En attente de messages...")
    print("===================================")

    channel.start_consuming()


if __name__ == "__main__":
    main()
