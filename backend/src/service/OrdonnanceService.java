package service;

import model.Ordonnance;
import model.LigneOrdonnance;

import repository.OrdonnanceRepository;
import repository.LigneOrdonnanceRepository;
import repository.ConsultationRepository;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class OrdonnanceService {

    @Autowired
    private OrdonnanceRepository ordonnanceRepository;

    @Autowired
    private LigneOrdonnanceRepository ligneRepository;

    @Autowired
    private ConsultationRepository consultationRepository;

    // Créer une ordonnance avec plusieurs médicaments
    public Ordonnance create(Ordonnance ordonnance) throws Exception {

        if (ordonnance == null) {
            throw new IllegalArgumentException("Ordonnance obligatoire");
        }

        if (ordonnance.getIdConsultation() <= 0) {
            throw new IllegalArgumentException("Consultation invalide");
        }

        // Vérifier que la consultation existe
        if (consultationRepository.findById(ordonnance.getIdConsultation()) == null) {

            throw new IllegalArgumentException("La consultation n'existe pas");
        }

        // Vérifier qu'une ordonnance n'existe pas déjà
        if (ordonnanceRepository.findByConsultationId(ordonnance.getIdConsultation()) != null) {

            throw new IllegalArgumentException("Cette consultation possède déjà une ordonnance");
        }

        List<LigneOrdonnance> lignes = ordonnance.getLignes();

        if (lignes == null || lignes.isEmpty()) {
            throw new IllegalArgumentException("L'ordonnance doit contenir au moins un médicament");
        }

        // Vérifier chaque médicament
        for (LigneOrdonnance ligne : lignes) {

            if (ligne == null) {
                throw new IllegalArgumentException("Une ligne de médicament est invalide");
            }

            if (estVide(ligne.getMedicament())
                    || estVide(ligne.getPosologie())
                    || estVide(ligne.getDuree())
                    || estVide(ligne.getFrequence())) {

                throw new IllegalArgumentException("Tous les champs du médicament sont obligatoires");
            }
        }

        // Enregistrement transactionnel
        return ordonnanceRepository.saveWithLignes(ordonnance);
    }

    // Rechercher une ordonnance par son identifiant
    public Ordonnance findById(int id) throws Exception {

        if (id <= 0) {
            throw new IllegalArgumentException("Identifiant ordonnance invalide");
        }

        Ordonnance ordonnance = ordonnanceRepository.findById(id);

        if (ordonnance != null) {
            ordonnance.setLignes(ligneRepository.findByOrdonnanceId(id));
        }

        return ordonnance;
    }

    // Rechercher l'ordonnance d'une consultation
    public Ordonnance findByConsultationId(int idConsultation)
            throws Exception {

        if (idConsultation <= 0) {
            throw new IllegalArgumentException("Identifiant consultation invalide");
        }

        Ordonnance ordonnance = ordonnanceRepository.findByConsultationId(idConsultation);

        if (ordonnance != null) {
            ordonnance.setLignes(ligneRepository.findByOrdonnanceId(ordonnance.getId()));
        }

        return ordonnance;
    }

    private boolean estVide(String valeur) {
        return valeur == null || valeur.trim().isEmpty();
    }
}
