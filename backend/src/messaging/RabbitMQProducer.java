package messaging;

import com.rabbitmq.client.Connection;
import com.rabbitmq.client.ConnectionFactory;
import com.rabbitmq.client.Channel;
import com.rabbitmq.client.AMQP;

import java.nio.charset.StandardCharsets;
import org.springframework.stereotype.Component;
import java.util.UUID;

@Component
public class RabbitMQProducer {

    private static final String HOST = "localhost";
    private static final int PORT = 5672;

    private static final String USERNAME = "admin";
    private static final String PASSWORD = "admin123";

    private static final String QUEUE_NAME = "patient.queue";

    public void sendGenerateQrMessage(int consultationId) throws Exception {

        ConnectionFactory factory = new ConnectionFactory();

        factory.setHost(HOST);
        factory.setPort(PORT);
        factory.setUsername(USERNAME);
        factory.setPassword(PASSWORD);

        try (
            Connection connection = factory.newConnection();
            Channel channel = connection.createChannel()
        ) {

            // Déclarer la file RabbitMQ
            channel.queueDeclare(
                QUEUE_NAME,
                true,
                false,
                false,
                null
            );

            // Identifiant unique du message
            String messageId = UUID.randomUUID().toString();

            // Construire le message JSON
            String message = "{"
                + "\"messageId\":\"" + messageId + "\","
                + "\"consultationId\":" + consultationId + ","
                + "\"action\":\"GENERATE_QR\""
                + "}";

            // Message persistant
            AMQP.BasicProperties properties =
                new AMQP.BasicProperties.Builder()
                    .contentType("application/json")
                    .deliveryMode(2)
                    .messageId(messageId)
                    .build();

            // Envoyer dans la file
            channel.basicPublish(
                "",
                QUEUE_NAME,
                properties,
                message.getBytes(StandardCharsets.UTF_8)
            );

            System.out.println(
                "Message envoyé à RabbitMQ : " + message
            );
        }
    }
}
