package repository;

import model.Utilisateur;

import org.springframework.stereotype.Repository;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;

@Repository
public class UtilisateurRepository {

    private static final String URL = "jdbc:mysql://[::1]:3306/patient";

    private static final String USER = "root";
    private static final String PASSWORD = "";

    private Connection getConnection() throws Exception {
        Class.forName("com.mysql.cj.jdbc.Driver");

        return DriverManager.getConnection(URL,USER,PASSWORD);
    }

    
    //Recherche un utilisateur à partir de son email.
   
    public Utilisateur findByEmail(String email) throws Exception {

        String sql = """
            SELECT id, email, mot_de_passe_hash, role,
                   id_medecin, id_patient
            FROM utilisateur
            WHERE email = ?
        """;

        try (Connection connection = getConnection();
            PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setString(1, email);

            try (ResultSet result = statement.executeQuery()) {

                if (result.next()) {

                    Utilisateur utilisateur = new Utilisateur();

                    utilisateur.setId(result.getInt("id"));
                    utilisateur.setEmail(result.getString("email"));
                    utilisateur.setMotDePasseHash(result.getString("mot_de_passe_hash"));
                    utilisateur.setRole(result.getString("role"));

                    int idMedecin = result.getInt("id_medecin");
                    utilisateur.setIdMedecin(result.wasNull() ? null : idMedecin);

                    int idPatient = result.getInt("id_patient");
                    utilisateur.setIdPatient(result.wasNull() ? null : idPatient);

                    return utilisateur;
                }
            }
        }

        return null;
    }
}
