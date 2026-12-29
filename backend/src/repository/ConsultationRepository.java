package repository;

import model.Consultation;

import org.springframework.stereotype.Repository;

import java.sql.Connection;
import java.sql.Date;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.Timestamp;
import java.math.BigDecimal;
import java.util.ArrayList;
import java.util.List;

@Repository
public class ConsultationRepository {

    private static final String URL = "jdbc:mysql://[::1]:3306/patient";

    private static final String USER = "root";
    private static final String PASSWORD = "";

    public ConsultationRepository() {
        try {
            Class.forName("com.mysql.cj.jdbc.Driver");
        } catch (ClassNotFoundException e) {
            throw new RuntimeException("Driver MySQL introuvable",e);
        }
    }

    private Connection getConnection() throws Exception {
        return DriverManager.getConnection(URL,USER,PASSWORD);
    }

    // Enregistrer une consultation
    
    public Consultation save(Consultation consultation) throws Exception {

        String sql =
                "INSERT INTO consultation " +
                "(id_patient, id_medecin, id_etablissement, " +
                "temperature, tension_systolique, tension_diastolique, " +
                "poids, pouls) " +
                "VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        try (Connection connection = getConnection();
                PreparedStatement statement = connection.prepareStatement(
                        sql,
                        java.sql.Statement.RETURN_GENERATED_KEYS)) {

            statement.setInt(1, consultation.getIdPatient());
            statement.setInt(2, consultation.getIdMedecin());
            statement.setInt(3, consultation.getIdEtablissement());

            statement.setBigDecimal(4, consultation.getTemperature());

            if (consultation.getTensionSystolique() != null) {
                statement.setInt(5, consultation.getTensionSystolique());
            } else {
                statement.setNull(5, java.sql.Types.INTEGER);
            }

            if (consultation.getTensionDiastolique() != null) {
                statement.setInt(6, consultation.getTensionDiastolique());
            } else {
                statement.setNull(6, java.sql.Types.INTEGER);
            }

            statement.setBigDecimal(7, consultation.getPoids());

            if (consultation.getPouls() != null) {
                statement.setInt(8, consultation.getPouls());
            } else {
                statement.setNull(8, java.sql.Types.INTEGER);
            }

            statement.executeUpdate();

            try (ResultSet rs = statement.getGeneratedKeys()) {

                if (rs.next()) {
                    int id = rs.getInt(1);
                    consultation.setId(id);
                } else {
                    throw new Exception("Impossible de récupérer l'identifiant de la consultation");
                }
            }
        }

        // Récupérer la consultation complète depuis MariaDB
        return findById(consultation.getId());
    }


    // Rechercher une consultation par son identifiant
    public Consultation findById(int id) throws Exception {

        String sql = "SELECT * FROM consultation WHERE id = ?";

        try (Connection connection = getConnection();
                PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, id);

            try (ResultSet rs = statement.executeQuery()) {

                if (rs.next()) {
                    return mapConsultation(rs);
                }
            }
        }

        return null;
    }


    // Récupérer toutes les consultations
    public List<Consultation> findAll() throws Exception {

        List<Consultation> consultations = new ArrayList<>();

        String sql =
                "SELECT * FROM consultation " +
                "ORDER BY date_consultation DESC";

        try (Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(sql)) {

            try (ResultSet rs = statement.executeQuery()) {

                while (rs.next()) {
                    consultations.add(mapConsultation(rs));
                }
            }
        }

        return consultations;
    }

    // Récupérer toutes les consultations d'un patient
    public List<Consultation> findByPatientId(int idPatient) throws Exception {

        List<Consultation> consultations = new ArrayList<>();

        String sql =
                "SELECT * FROM consultation " +
                "WHERE id_patient = ? " +
                "ORDER BY date_consultation DESC";

        try (Connection connection = getConnection();
                PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, idPatient);

            try (ResultSet rs = statement.executeQuery()) {

                while (rs.next()) {
                    consultations.add(mapConsultation(rs));
                }
            }
        }

        return consultations;
    }

    // Convertir un résultat SQL en objet Consultation
    private Consultation mapConsultation(ResultSet rs) throws Exception {

        Consultation consultation = new Consultation();

        consultation.setId(rs.getInt("id"));
        consultation.setIdPatient(rs.getInt("id_patient"));
        consultation.setIdMedecin(rs.getInt("id_medecin"));
        consultation.setIdEtablissement(rs.getInt("id_etablissement"));

        Timestamp date = rs.getTimestamp("date_consultation");

        if (date != null) {
            consultation.setDateConsultation(date.toLocalDateTime());
        }

        consultation.setTemperature(rs.getBigDecimal("temperature"));

        int systolique = rs.getInt("tension_systolique");
        consultation.setTensionSystolique(rs.wasNull() ? null : systolique);

        int diastolique = rs.getInt("tension_diastolique");
        consultation.setTensionDiastolique(rs.wasNull() ? null : diastolique);

        consultation.setPoids(rs.getBigDecimal("poids"));

        int pouls = rs.getInt("pouls");
        consultation.setPouls(rs.wasNull() ? null : pouls);

        return consultation;
    }
}
