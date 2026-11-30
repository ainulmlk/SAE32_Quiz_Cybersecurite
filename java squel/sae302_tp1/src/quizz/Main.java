package quizz;

import javafx.application.Application;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.stage.Stage;

public class Main extends Application {

    @Override
    public void start(Stage fenetre) throws Exception {
        FXMLLoader loader = new FXMLLoader(getClass().getResource("quiz.fxml"));
        Parent racine = loader.load();
        QuizController controleur = loader.getController();
        controleur.setQuizz(exemple());

        fenetre.setTitle("Quiz cybersécurité");
        fenetre.setScene(new Scene(racine, 600, 400));
        fenetre.show();
    }

    /** Quizz de test, en attendant les vraies questions. */
    private Quizz exemple() {
        Quizz quizz = new Quizz();

        Question q1 = new Question(1, "Que signifie HTTPS ?", "qcm");
        q1.ajouterReponse(new Reponse("HyperText Transfer Protocol Secure", true,
                "Le S indique que les échanges sont chiffrés."));
        q1.ajouterReponse(new Reponse("High Transfer Text Protocol System", false));
        quizz.ajouterQuestion(q1);

        Question q2 = new Question(2, "Quelles pratiques rendent un mot de passe plus sûr ?", "choix_multiple");
        q2.ajouterReponse(new Reponse("Il est long", true));
        q2.ajouterReponse(new Reponse("Il est unique pour chaque site", true));
        q2.ajouterReponse(new Reponse("Il contient mon prénom", false));
        quizz.ajouterQuestion(q2);

        return quizz;
    }

    public static void main(String[] args) {
        launch(args);   // seule méthode static
    }
}
