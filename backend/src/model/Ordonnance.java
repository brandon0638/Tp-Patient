package model;

import java.time.LocalDateTime;
import java.util.ArrayList;
import java.util.List;

public class Ordonnance {

    private int id;
    private int idConsultation;
    private LocalDateTime dateCreation;

    // Une ordonnance peut contenir plusieurs médicaments
    private List<LigneOrdonnance> lignes = new ArrayList<>();

    public Ordonnance() {
    }

    public Ordonnance(int idConsultation) {
        this.idConsultation = idConsultation;
    }

    // Getters et Setters

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public int getIdConsultation() {
        return idConsultation;
    }

    public void setIdConsultation(int idConsultation) {
        this.idConsultation = idConsultation;
    }

    public LocalDateTime getDateCreation() {
        return dateCreation;
    }

    public void setDateCreation(LocalDateTime dateCreation) {
        this.dateCreation = dateCreation;
    }

    public List<LigneOrdonnance> getLignes() {
        return lignes;
    }

    public void setLignes(List<LigneOrdonnance> lignes) {
        this.lignes = lignes;
    }
}
