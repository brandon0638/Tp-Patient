import pika
import json
from qr_generator import generate_qr_code

# Configuration RabbitMQ
RABBITMQ_HOST = "localhost"
RABBITMQ_PORT = 5672
RABBITMQ_USER = "admin"
RABBITMQ_PASSWORD = "admin123"

QUEUE_NAME = "patient.queue"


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
        # Erreur permanente : message invalide
        print(f"Message rejeté : {e}")

        ch.basic_nack(
            delivery_tag=method.delivery_tag,
            requeue=False
        )

    except Exception as e:
        # Erreur potentiellement temporaire
        print(f"Erreur temporaire : {e}")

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
