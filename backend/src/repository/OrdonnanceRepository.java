package repository;

import model.Ordonnance;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.Timestamp;
import java.sql.Statement;
import org.springframework.stereotype.Repository;

import java.time.LocalDateTime;

@Repository
public class OrdonnanceRepository {

    private static final String URL = "jdbc:mysql://[::1]:3306/patient";
    private static final String USER = "root";
    private static final String PASSWORD = "";

    private Connection getConnection() throws Exception {
        Class.forName("com.mysql.cj.jdbc.Driver");
        return java.sql.DriverManager.getConnection(URL, USER, PASSWORD);
    }

    // Enregistrer une ordonnance
    public Ordonnance save(Ordonnance ordonnance) throws Exception {

        String sql = "INSERT INTO ordonnance (id_consultation) VALUES (?)";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) {

            statement.setInt(1, ordonnance.getIdConsultation());

            statement.executeUpdate();

            try (ResultSet rs = statement.getGeneratedKeys()) {
                if (rs.next()) {
                    ordonnance.setId(rs.getInt(1));
                } else {
                    throw new Exception("Impossible de récupérer l'identifiant de l'ordonnance");
                }
            }
        }

        return findById(ordonnance.getId());
    }

    // Rechercher une ordonnance par son identifiant
    public Ordonnance findById(int id) throws Exception {

        String sql = "SELECT * FROM ordonnance WHERE id = ?";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, id);

            try (ResultSet rs = statement.executeQuery()) {

                if (rs.next()) {
                    return mapOrdonnance(rs);
                }
            }
        }

        return null;
    }

    // Rechercher l'ordonnance d'une consultation
    public Ordonnance findByConsultationId(int idConsultation) throws Exception {

        String sql = "SELECT * FROM ordonnance WHERE id_consultation = ?";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, idConsultation);

            try (ResultSet rs = statement.executeQuery()) {

                if (rs.next()) {
                    return mapOrdonnance(rs);
                }
            }
        }

        return null;
    }

    // Convertir ResultSet en objet Ordonnance
    private Ordonnance mapOrdonnance(ResultSet rs) throws Exception {

        Ordonnance ordonnance = new Ordonnance();

        ordonnance.setId(rs.getInt("id"));
        ordonnance.setIdConsultation(rs.getInt("id_consultation"));

        Timestamp timestamp = rs.getTimestamp("date_creation");

        if (timestamp != null) {
            ordonnance.setDateCreation(timestamp.toLocalDateTime());
        }

        return ordonnance;
    }


    public Ordonnance saveWithLignes(Ordonnance ordonnance) throws Exception {

        String sqlOrdonnance = "INSERT INTO ordonnance (id_consultation) VALUES (?)";

        String sqlLigne =
                "INSERT INTO ligne_ordonnance " +
                "(id_ordonnance, medicament, posologie, duree, frequence) " +
                "VALUES (?, ?, ?, ?, ?)";

        try (Connection connection = getConnection()) {

            connection.setAutoCommit(false);

            try {
                // 1. Enregistrer l'ordonnance
                try (PreparedStatement statement = connection.prepareStatement(
                        sqlOrdonnance, Statement.RETURN_GENERATED_KEYS)) {

                    statement.setInt(1, ordonnance.getIdConsultation());
                    statement.executeUpdate();

                    try (ResultSet rs = statement.getGeneratedKeys()) {
                        if (rs.next()) {
                            ordonnance.setId(rs.getInt(1));
                        } else {
                            throw new Exception(
                                    "Impossible de récupérer l'identifiant de l'ordonnance"
                            );
                        }
                    }
                }

                // 2. Enregistrer chaque médicament
                if (ordonnance.getLignes() != null) {

                    try (PreparedStatement statement = connection.prepareStatement(
                            sqlLigne, Statement.RETURN_GENERATED_KEYS)) {

                        for (model.LigneOrdonnance ligne : ordonnance.getLignes()) {

                            ligne.setIdOrdonnance(ordonnance.getId());

                            statement.setInt(1, ordonnance.getId());
                            statement.setString(2, ligne.getMedicament());
                            statement.setString(3, ligne.getPosologie());
                            statement.setString(4, ligne.getDuree());
                            statement.setString(5, ligne.getFrequence());

                            statement.executeUpdate();

                            try (ResultSet rs = statement.getGeneratedKeys()) {
                                if (rs.next()) {
                                    ligne.setId(rs.getInt(1));
                                } else {
                                    throw new Exception(
                                            "Impossible de récupérer l'identifiant du médicament"
                                    );
                                }
                            }
                        }
                    }
                }

                // 3. Valider toute la transaction
                connection.commit();

            } catch (Exception e) {

                // En cas d'erreur, annuler toutes les insertions
                connection.rollback();
                throw e;
            }
        }

        // 4. Récupérer la date de création depuis MariaDB
        Ordonnance resultat = findById(ordonnance.getId());

        if (resultat != null) {
            resultat.setLignes(ordonnance.getLignes());
        }

        return resultat;
    }

}
