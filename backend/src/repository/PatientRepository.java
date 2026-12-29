package repository;

import model.Patient;

import org.springframework.stereotype.Repository;

import java.sql.Connection;
import java.sql.Date;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.util.ArrayList;
import java.util.List;

@Repository
public class PatientRepository {

    // private static final String URL = "jdbc:mysql://localhost:3306/patient";
    private static final String URL = "jdbc:mysql://[::1]:3306/patient";

    private static final String USER = "root";
    private static final String PASSWORD = "";

    public PatientRepository() {
        try {
            Class.forName("com.mysql.cj.jdbc.Driver");
        } catch (ClassNotFoundException e) {
            throw new RuntimeException(
                    "Driver MySQL introuvable",
                    e
            );
        }
    }

    private Connection getConnection() throws Exception {
        return DriverManager.getConnection(
                URL,
                USER,
                PASSWORD
        );
    }

    
    public Patient save(Patient patient) throws Exception {

        String sql =
                "INSERT INTO patient " +
                "(nom, prenom, date_naissance, sexe, adresse, telephone) " +
                "VALUES (?, ?, ?, ?, ?, ?)";

        try (
                Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(
                                sql,
                                java.sql.Statement.RETURN_GENERATED_KEYS
                        )
        ) {

            statement.setString(1, patient.getNom());
            statement.setString(2, patient.getPrenom());

            if (patient.getDateNaissance() != null) {
                statement.setDate(
                        3,
                        Date.valueOf(patient.getDateNaissance())
                );
            } else {
                statement.setDate(3, null);
            }

            statement.setString(4, patient.getSexe());
            statement.setString(5, patient.getAdresse());
            statement.setString(6, patient.getTelephone());

            statement.executeUpdate();

            try (ResultSet rs = statement.getGeneratedKeys()) {
                if (rs.next()) {
                    patient.setId(rs.getInt(1));
                }
            }
        }

        return patient;
    }

    
    public List<Patient> getAll() throws Exception {

        List<Patient> patients = new ArrayList<>();

        String sql =
                "SELECT id, nom, prenom, date_naissance, " +
                "sexe, adresse, telephone " +
                "FROM patient " +
                "ORDER BY id";

        try (
                Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(sql);
                ResultSet rs = statement.executeQuery()
        ) {

            while (rs.next()) {
                patients.add(mapPatient(rs));
            }
        }

        return patients;
    }

    
    public Patient findById(int id) throws Exception {

        String sql =
                "SELECT id, nom, prenom, date_naissance, " +
                "sexe, adresse, telephone " +
                "FROM patient " +
                "WHERE id = ?";

        try (
                Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(sql)
        ) {

            statement.setInt(1, id);

            try (ResultSet rs = statement.executeQuery()) {

                if (rs.next()) {
                    return mapPatient(rs);
                }
            }
        }

        return null;
    }

  
    public boolean update(Patient patient) throws Exception {

        String sql =
                "UPDATE patient SET " +
                "nom = ?, " +
                "prenom = ?, " +
                "date_naissance = ?, " +
                "sexe = ?, " +
                "adresse = ?, " +
                "telephone = ? " +
                "WHERE id = ?";

        try (
                Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(sql)
        ) {

            statement.setString(1, patient.getNom());
            statement.setString(2, patient.getPrenom());

            if (patient.getDateNaissance() != null) {
                statement.setDate(
                        3,
                        Date.valueOf(patient.getDateNaissance())
                );
            } else {
                statement.setDate(3, null);
            }

            statement.setString(4, patient.getSexe());
            statement.setString(5, patient.getAdresse());
            statement.setString(6, patient.getTelephone());
            statement.setInt(7, patient.getId());

            return statement.executeUpdate() > 0;
        }
    }

    
    public boolean delete(int id) throws Exception {

        String sql =
                "DELETE FROM patient WHERE id = ?";

        try (
                Connection connection = getConnection();
                PreparedStatement statement =
                        connection.prepareStatement(sql)
        ) {

            statement.setInt(1, id);

            return statement.executeUpdate() > 0;
        }
    }

    private Patient mapPatient(ResultSet rs) throws Exception {

        Patient patient = new Patient();

        patient.setId(rs.getInt("id"));
        patient.setNom(rs.getString("nom"));
        patient.setPrenom(rs.getString("prenom"));

        Date date = rs.getDate("date_naissance");

        if (date != null) {
            patient.setDateNaissance(
                    date.toLocalDate()
            );
        }

        patient.setSexe(rs.getString("sexe"));
        patient.setAdresse(rs.getString("adresse"));
        patient.setTelephone(rs.getString("telephone"));

        return patient;
    }
}