package model;

public class Utilisateur {

    private int id;
    private String email;
    private String motDePasseHash;
    private String role;
    private Integer idMedecin;
    private Integer idPatient;

   
    public Utilisateur() {
    }

    
    public Utilisateur(String email,String motDePasseHash,String role,Integer idMedecin,Integer idPatient) {

        this.email = email;
        this.motDePasseHash = motDePasseHash;
        this.role = role;
        this.idMedecin = idMedecin;
        this.idPatient = idPatient;
    }

    

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public String getEmail() {
        return email;
    }

    public void setEmail(String email) {
        this.email = email;
    }

    public String getMotDePasseHash() {
        return motDePasseHash;
    }

    public void setMotDePasseHash(String motDePasseHash) {
        this.motDePasseHash = motDePasseHash;
    }

    public String getRole() {
        return role;
    }

    public void setRole(String role) {
        this.role = role;
    }

    public Integer getIdMedecin() {
        return idMedecin;
    }

    public void setIdMedecin(Integer idMedecin) {
        this.idMedecin = idMedecin;
    }

    public Integer getIdPatient() {
        return idPatient;
    }

    public void setIdPatient(Integer idPatient) {
        this.idPatient = idPatient;
    }
}
