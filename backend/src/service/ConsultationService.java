package service;

import model.Consultation;
import repository.ConsultationRepository;
import repository.PatientRepository;
import messaging.RabbitMQProducer;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class ConsultationService {

    @Autowired
    private ConsultationRepository consultationRepository;

    @Autowired
    private PatientRepository patientRepository;

    @Autowired
    private RabbitMQProducer rabbitMQProducer;

    // Créer une consultation
    public Consultation create(
            Consultation consultation,
            int idMedecinConnecte
    ) throws Exception {

        // 1. Vérifier que le patient est renseigné
        if (consultation.getIdPatient() <= 0) {
            throw new IllegalArgumentException(
                    "Identifiant du patient invalide"
            );
        }

        // 2. Vérifier que le patient existe
        if (patientRepository.findById(
                consultation.getIdPatient()) == null) {

            throw new IllegalArgumentException(
                    "Patient introuvable"
            );
        }

        // 3. Vérifier le médecin connecté
        if (idMedecinConnecte <= 0) {
            throw new IllegalArgumentException(
                    "Médecin non valide"
            );
        }

        // Le médecin vient de la session
        consultation.setIdMedecin(idMedecinConnecte);

        // 4. Vérifier l'établissement
        if (consultation.getIdEtablissement() <= 0) {
            throw new IllegalArgumentException(
                    "Identifiant de l'établissement invalide"
            );
        }

        // 5. Vérifier les paramètres médicaux facultatifs
        if (consultation.getTemperature() != null
                && consultation.getTemperature().signum() <= 0) {

            throw new IllegalArgumentException(
                    "La température doit être positive"
            );
        }

        if (consultation.getPoids() != null
                && consultation.getPoids().signum() <= 0) {

            throw new IllegalArgumentException(
                    "Le poids doit être positif"
            );
        }

        if (consultation.getTensionSystolique() != null
                && consultation.getTensionSystolique() <= 0) {

            throw new IllegalArgumentException(
                    "La tension systolique doit être positive"
            );
        }

        if (consultation.getTensionDiastolique() != null
                && consultation.getTensionDiastolique() <= 0) {

            throw new IllegalArgumentException(
                    "La tension diastolique doit être positive"
            );
        }

        if (consultation.getPouls() != null
                && consultation.getPouls() <= 0) {

            throw new IllegalArgumentException(
                    "Le pouls doit être positif"
            );
        }

        // 6. Enregistrer la consultation dans la base
        Consultation savedConsultation =
                consultationRepository.save(consultation);

        // 7. Envoyer le message RabbitMQ avec l'ID de consultation
        rabbitMQProducer.sendGenerateQrMessage(
                savedConsultation.getId()
        );

        // 8. Retourner la consultation enregistrée
        return savedConsultation;
    }

    // Récupérer une consultation par son identifiant
    public Consultation findById(int id) throws Exception {

        if (id <= 0) {
            throw new IllegalArgumentException(
                    "Identifiant de consultation invalide"
            );
        }

        return consultationRepository.findById(id);
    }

    // Récupérer toutes les consultations
    public List<Consultation> findAll() throws Exception {
        return consultationRepository.findAll();
    }

    // Récupérer les consultations d'un patient
    public List<Consultation> findByPatientId(
            int idPatient
    ) throws Exception {

        if (idPatient <= 0) {
            throw new IllegalArgumentException(
                    "Identifiant du patient invalide"
            );
        }

        return consultationRepository.findByPatientId(idPatient);
    }
}
