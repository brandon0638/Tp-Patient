package repository;

import model.LigneOrdonnance;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.Statement;
import org.springframework.stereotype.Repository;

import java.util.ArrayList;
import java.util.List;

@Repository
public class LigneOrdonnanceRepository {

    private static final String URL = "jdbc:mysql://[::1]:3306/patient";
    private static final String USER = "root";
    private static final String PASSWORD = "";

    private Connection getConnection() throws Exception {
        Class.forName("com.mysql.cj.jdbc.Driver");
        return java.sql.DriverManager.getConnection(URL, USER, PASSWORD);
    }

    // Enregistrer un médicament
    public LigneOrdonnance save(LigneOrdonnance ligne) throws Exception {

        String sql =
                "INSERT INTO ligne_ordonnance " +
                "(id_ordonnance, medicament, posologie, duree, frequence) " +
                "VALUES (?, ?, ?, ?, ?)";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(
                     sql, Statement.RETURN_GENERATED_KEYS)) {

            statement.setInt(1, ligne.getIdOrdonnance());
            statement.setString(2, ligne.getMedicament());
            statement.setString(3, ligne.getPosologie());
            statement.setString(4, ligne.getDuree());
            statement.setString(5, ligne.getFrequence());

            statement.executeUpdate();

            try (ResultSet rs = statement.getGeneratedKeys()) {
                if (rs.next()) {
                    ligne.setId(rs.getInt(1));
                } else {
                    throw new Exception("Impossible de récupérer l'identifiant du médicament");
                }
            }
        }

        return ligne;
    }

    // Rechercher un médicament par son identifiant
    public LigneOrdonnance findById(int id) throws Exception {

        String sql = "SELECT * FROM ligne_ordonnance WHERE id = ?";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, id);

            try (ResultSet rs = statement.executeQuery()) {

                if (rs.next()) {
                    return mapLigne(rs);
                }
            }
        }

        return null;
    }

    // Récupérer tous les médicaments d'une ordonnance
    public List<LigneOrdonnance> findByOrdonnanceId(int idOrdonnance) throws Exception {

        List<LigneOrdonnance> lignes = new ArrayList<>();

        String sql = "SELECT * FROM ligne_ordonnance " +
                "WHERE id_ordonnance = ? ORDER BY id ASC";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, idOrdonnance);

            try (ResultSet rs = statement.executeQuery()) {

                while (rs.next()) {
                    lignes.add(mapLigne(rs));
                }
            }
        }

        return lignes;
    }

    // Supprimer tous les médicaments d'une ordonnance
    public void deleteByOrdonnanceId(int idOrdonnance) throws Exception {

        String sql = "DELETE FROM ligne_ordonnance WHERE id_ordonnance = ?";

        try (Connection connection = getConnection();
             PreparedStatement statement = connection.prepareStatement(sql)) {

            statement.setInt(1, idOrdonnance);
            statement.executeUpdate();
        }
    }

    // Convertir ResultSet en objet LigneOrdonnance
    private LigneOrdonnance mapLigne(ResultSet rs) throws Exception {

        LigneOrdonnance ligne = new LigneOrdonnance();

        ligne.setId(rs.getInt("id"));
        ligne.setIdOrdonnance(rs.getInt("id_ordonnance"));
        ligne.setMedicament(rs.getString("medicament"));
        ligne.setPosologie(rs.getString("posologie"));
        ligne.setDuree(rs.getString("duree"));
        ligne.setFrequence(rs.getString("frequence"));

        return ligne;
    }
}
