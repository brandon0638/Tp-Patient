package model;

import java.math.BigDecimal;
import java.time.LocalDateTime;

public class Consultation {

    private int id;
    private int idPatient;
    private int idMedecin;
    private int idEtablissement;

    private LocalDateTime dateConsultation;

    private BigDecimal temperature;
    private Integer tensionSystolique;
    private Integer tensionDiastolique;
    private BigDecimal poids;
    private Integer pouls;

    public Consultation() {
    }

    public Consultation(int idPatient,int idMedecin,int idEtablissement,BigDecimal temperature,Integer tensionSystolique,Integer tensionDiastolique,BigDecimal poids,Integer pouls) {
        this.idPatient = idPatient;
        this.idMedecin = idMedecin;
        this.idEtablissement = idEtablissement;
        this.temperature = temperature;
        this.tensionSystolique = tensionSystolique;
        this.tensionDiastolique = tensionDiastolique;
        this.poids = poids;
        this.pouls = pouls;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public int getIdPatient() {
        return idPatient;
    }

    public void setIdPatient(int idPatient) {
        this.idPatient = idPatient;
    }

    public int getIdMedecin() {
        return idMedecin;
    }

    public void setIdMedecin(int idMedecin) {
        this.idMedecin = idMedecin;
    }

    public int getIdEtablissement() {
        return idEtablissement;
    }

    public void setIdEtablissement(int idEtablissement) {
        this.idEtablissement = idEtablissement;
    }

    public LocalDateTime getDateConsultation() {
        return dateConsultation;
    }

    public void setDateConsultation(LocalDateTime dateConsultation) {
        this.dateConsultation = dateConsultation;
    }

    public BigDecimal getTemperature() {
        return temperature;
    }

    public void setTemperature(BigDecimal temperature) {
        this.temperature = temperature;
    }

    public Integer getTensionSystolique() {
        return tensionSystolique;
    }

    public void setTensionSystolique(Integer tensionSystolique) {
        this.tensionSystolique = tensionSystolique;
    }

    public Integer getTensionDiastolique() {
        return tensionDiastolique;
    }

    public void setTensionDiastolique(Integer tensionDiastolique) {
        this.tensionDiastolique = tensionDiastolique;
    }

    public BigDecimal getPoids() {
        return poids;
    }

    public void setPoids(BigDecimal poids) {
        this.poids = poids;
    }

    public Integer getPouls() {
        return pouls;
    }

    public void setPouls(Integer pouls) {
        this.pouls = pouls;
    }
}
