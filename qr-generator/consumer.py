import pika
import json
from qr_generator import generate_qr_code

# Configuration RabbitMQ
RABBITMQ_HOST = "localhost"
RABBITMQ_PORT = 5672
RABBITMQ_USER = "admin"
RABBITMQ_PASSWORD = "TON_MOT_DE_PASSE"

QUEUE_NAME = "patient.queue"
MAX_RETRIES = 3


def traiter_message(ch, method, properties, body):
    try:
        # 1. Vérifier le format JSON
        message = json.loads(body.decode("utf-8"))

        # 2. Vérifier les champs obligatoires
        message_id = message["messageId"]
        patient_id = message["patientId"]
        action = message["action"]

        if not isinstance(message_id, str) or not message_id.strip():
            raise ValueError("messageId invalide")

        if not isinstance(patient_id, int) or patient_id <= 0:
            raise ValueError("patientId invalide")

        if action != "GENERATE_QR":
            raise ValueError(f"Action inconnue : {action}")

        print(f"\nMessage reçu : {message_id}")
        print(f"Patient ID : {patient_id}")
        print(f"Action : {action}")

        # 3. Générer le QR Code
        generate_qr_code({"id": patient_id})

        print(f"QR code généré pour le patient {patient_id}")

        # 4. Confirmer le traitement
        ch.basic_ack(delivery_tag=method.delivery_tag)

    except (json.JSONDecodeError, KeyError, ValueError) as e:
        # Erreur permanente : envoyer directement vers la DLQ
        print(f"Message rejeté : {e}")

        ch.basic_nack(
            delivery_tag=method.delivery_tag,
            requeue=False
        )

    except Exception as e:
        # Erreur temporaire : compter les tentatives
        headers = properties.headers or {}
        retry_count = headers.get("x-retry-count", 0)

        print(f"Erreur temporaire : {e}")
        print(f"Tentative : {retry_count + 1}/{MAX_RETRIES}")

        if retry_count + 1 >= MAX_RETRIES:
            print("Nombre maximal de tentatives atteint. Envoi vers la DLQ.")

            ch.basic_nack(
                delivery_tag=method.delivery_tag,
                requeue=False
            )
        else:
            # Pour une vraie politique de retry, il faudra
            # republier le message avec un compteur incrémenté.
            print("Message remis en file d'attente.")
            ch.basic_nack(
                delivery_tag=method.delivery_tag,
                requeue=True
            )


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

    channel.queue_declare(
        queue=QUEUE_NAME,
        durable=True
    )

    channel.basic_qos(prefetch_count=1)

    channel.basic_consume(
        queue=QUEUE_NAME,
        on_message_callback=traiter_message
    )

    print("Consumer connecté à RabbitMQ.")
    print(f"En attente de messages dans : {QUEUE_NAME}")

    channel.start_consuming()


if __name__ == "__main__":
    main()
