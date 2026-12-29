package repository;

import model.Etablissement;

import org.springframework.stereotype.Repository;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;

import java.util.ArrayList;
import java.util.List;

@Repository
public class EtablissementRepository {

    private static final String URL =
            "jdbc:mysql://[::1]:3306/patient";

    private static final String USER = "root";
    private static final String PASSWORD = "";

    public EtablissementRepository() {
        try {
            Class.forName("com.mysql.cj.jdbc.Driver");
        } catch (ClassNotFoundException e) {
            throw new RuntimeException(
                    "Driver MySQL introuvable", e
            );
        }
    }

    private Connection getConnection() throws Exception {
        return DriverManager.getConnection(
                URL, USER, PASSWORD
        );
    }

    public List<Etablissement> findAll() throws Exception {

        List<Etablissement> etablissements = new ArrayList<>();

        String sql = "SELECT * FROM etablissement ORDER BY nom";

        try (
            Connection connection = getConnection();
            PreparedStatement statement =
                    connection.prepareStatement(sql);
            ResultSet rs = statement.executeQuery()
        ) {

            while (rs.next()) {

                Etablissement etablissement = new Etablissement();

                etablissement.setId(rs.getInt("id"));
                etablissement.setNom(rs.getString("nom"));
                etablissement.setAdresse(rs.getString("adresse"));
                etablissement.setTelephone(rs.getString("telephone"));

                etablissements.add(etablissement);
            }
        }

        return etablissements;
    }
}
