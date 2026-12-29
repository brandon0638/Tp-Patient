package hashage;


import org.mindrot.jbcrypt.BCrypt;

public class HashTestPasswords {

    public static void main(String[] args) {

        String hashMedecin = BCrypt.hashpw(
            "Medecin123!",
            BCrypt.gensalt(12)
        );

        String hashPatient = BCrypt.hashpw(
            "Patient123!",
            BCrypt.gensalt(12)
        );

        System.out.println("HASH MEDECIN :");
        System.out.println(hashMedecin);

        System.out.println();

        System.out.println("HASH PATIENT :");
        System.out.println(hashPatient);
    }
}
