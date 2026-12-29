package service;

import model.Patient;
import repository.PatientRepository;
import messaging.RabbitMQProducer;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class PatientService {

    @Autowired
    private PatientRepository repository;

    @Autowired
    private RabbitMQProducer rabbitMQProducer;

    public Patient create(Patient patient) throws Exception {

        // 1. Enregistrer le patient dans MySQL
        Patient savedPatient = repository.save(patient);

        // 2. Envoyer le message à RabbitMQ
        rabbitMQProducer.sendGenerateQrMessage(savedPatient.getId());

        // 3. Retourner le patient enregistré
        return savedPatient;
    }

    public List<Patient> getAll() throws Exception {
        return repository.getAll();
    }

    public Patient findById(int id) throws Exception {
        return repository.findById(id);
    }

    public boolean update(Patient patient) throws Exception {
        return repository.update(patient);
    }

    public boolean delete(int id) throws Exception {
        return repository.delete(id);
    }
}
