import pika
import json
from qr_generator import generate_qr_code

# Configuration RabbitMQ
RABBITMQ_HOST = "localhost"
RABBITMQ_PORT = 5672
RABBITMQ_USER = "admin"
RABBITMQ_PASSWORD = "mot de pass"

QUEUE_NAME = "patient.queue"


def traiter_message(ch, method, properties, body):
    try:
        # Convertir le message JSON
        message = json.loads(body.decode("utf-8"))

        message_id = message["messageId"]
        patient_id = message["patientId"]
        action = message["action"]

        print(f"\nMessage reçu : {message_id}")
        print(f"Patient ID : {patient_id}")
        print(f"Action : {action}")

        if action == "GENERATE_QR":
            # Construire les données du patient
            patient = {"id": patient_id}

            # Générer le QR code
            generate_qr_code(patient)

            print(f"QR code généré pour le patient {patient_id}")

        # Confirmer le traitement à RabbitMQ
        ch.basic_ack(delivery_tag=method.delivery_tag)

    except Exception as e:
        print(f"Erreur lors du traitement : {e}")

        # Remettre le message dans la file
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

    # Déclarer la file (sans la recréer si elle existe déjà)
    channel.queue_declare(
        queue=QUEUE_NAME,
        durable=True
    )

    # Traiter un message à la fois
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
