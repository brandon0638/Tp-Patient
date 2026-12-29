package model;

public class LigneOrdonnance {

    private int id;
    private int idOrdonnance;

    private String medicament;
    private String posologie;
    private String duree;
    private String frequence;

    public LigneOrdonnance() {
    }

    public LigneOrdonnance(String medicament,String posologie,String duree,String frequence) {
        this.medicament = medicament;
        this.posologie = posologie;
        this.duree = duree;
        this.frequence = frequence;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public int getIdOrdonnance() {
        return idOrdonnance;
    }

    public void setIdOrdonnance(int idOrdonnance) {
        this.idOrdonnance = idOrdonnance;
    }

    public String getMedicament() {
        return medicament;
    }

    public void setMedicament(String medicament) {
        this.medicament = medicament;
    }

    public String getPosologie() {
        return posologie;
    }

    public void setPosologie(String posologie) {
        this.posologie = posologie;
    }

    public String getDuree() {
        return duree;
    }

    public void setDuree(String duree) {
        this.duree = duree;
    }

    public String getFrequence() {
        return frequence;
    }

    public void setFrequence(String frequence) {
        this.frequence = frequence;
    }
}
