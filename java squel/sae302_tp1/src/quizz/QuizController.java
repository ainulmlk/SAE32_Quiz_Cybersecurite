package quizz;

import java.util.ArrayList;
import java.util.List;
import javafx.fxml.FXML;
import javafx.scene.Node;
import javafx.scene.control.Button;
import javafx.scene.control.CheckBox;
import javafx.scene.control.Label;
import javafx.scene.layout.VBox;

public class QuizController {

    @FXML private Label lblProgression;
    @FXML private Label lblEnonce;
    @FXML private VBox boiteReponses;
    @FXML private Label lblResultat;
    @FXML private Button btnValider;

    private Quizz quizz;
    private int total;
    private int numero;        // nombre de questions déjà validées
    private boolean valide;    // true entre "Valider" et "Question suivante"

    /** Appelée par Main : donne le quizz à jouer et affiche la première question. */
    public void setQuizz(Quizz quizz) {
        this.quizz = quizz;
        this.total = quizz.getQuestions().size();
        this.numero = 0;
        afficher();
    }

    /** Affiche la question en cours avec une case à cocher par réponse. */
    private void afficher() {
        Question q = quizz.questionCourante();
        if (q == null) {
            afficherFin();
            return;
        }
        valide = false;
        lblProgression.setText("Question " + (numero + 1) + " sur " + total);
        lblEnonce.setText(q.getEnonce());
        lblResultat.setText("");
        btnValider.setText("Valider");

        boiteReponses.getChildren().clear();
        for (Reponse r : q.getReponses()) {
            CheckBox cb = new CheckBox(r.getContenu());
            cb.setUserData(r);              // on garde la Reponse dans la case
            boiteReponses.getChildren().add(cb);
        }
    }

    /** Clic sur le bouton : 1er clic = valider, 2e clic = question suivante. */
    @FXML
    private void onValider() {
        if (valide) {
            afficher();
            return;
        }

        // 1) on récupère les cases cochées
        List<Reponse> choix = new ArrayList<>();
        for (Node n : boiteReponses.getChildren()) {
            CheckBox cb = (CheckBox) n;
            if (cb.isSelected()) {
                choix.add((Reponse) cb.getUserData());
            }
        }

        // 2) on vérifie et on met à jour le score
        boolean juste = quizz.repondre(choix);
        numero++;
        valide = true;

        // 3) correction : vert = bonne réponse, rouge = case cochée à tort
        String explications = "";
        for (Node n : boiteReponses.getChildren()) {
            CheckBox cb = (CheckBox) n;
            Reponse r = (Reponse) cb.getUserData();
            cb.setDisable(true);
            if (r.isValide()) {
                cb.setStyle("-fx-opacity: 1; -fx-text-fill: green;");
                if (r.getExplications() != null) {
                    explications += "\n" + r.getExplications();
                }
            } else if (cb.isSelected()) {
                cb.setStyle("-fx-opacity: 1; -fx-text-fill: red;");
            }
        }
        lblResultat.setText((juste ? "Bien joué !" : "Pas tout à fait.") + explications);
        btnValider.setText(numero == total ? "Voir ma note" : "Question suivante");
    }

    /** Écran de fin : la note. */
    private void afficherFin() {
        lblProgression.setText("");
        lblEnonce.setText("Quiz terminé !");
        boiteReponses.getChildren().clear();
        lblResultat.setText("Ta note : " + quizz.getScore() + " / " + total);
        btnValider.setDisable(true);
    }
}
