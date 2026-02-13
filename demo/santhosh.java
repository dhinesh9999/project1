import java.util.Scanner;
import java.util.Random;

public class KariKagamKathiGame {

    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        Random random = new Random();

        String[] options = {"கறி", "காகம்", "கத்தி"};

        System.out.println("வணக்கம்! இது கறி, காகம், கத்தி கேம்.");
        System.out.println("தயவு செய்து உங்கள் தேர்வை உள்ளிடுங்கள்: (கறி, காகம், கத்தி)");
        
        String userChoice = scanner.nextLine();
        userChoice = userChoice.trim();

        if (!userChoice.equals("கறி") && !userChoice.equals("காகம்") && !userChoice.equals("கத்தி")) {
            System.out.println("தவறான தேர்வு! தயவு செய்து சரியானதை உள்ளிடுங்கள்.");
            scanner.close();
            return;
        }

        String computerChoice = options[random.nextInt(3)];
        System.out.println("கணினி தேர்ந்தெடுத்தது: " + computerChoice);

        // முடிவுகள்
        if (userChoice.equals(computerChoice)) {
            System.out.println("போட்டி சமம்!");
        } else if (
            (userChoice.equals("கறி") && computerChoice.equals("கத்தி")) ||
            (userChoice.equals("காகம்") && computerChoice.equals("கறி")) ||
            (userChoice.equals("கத்தி") && computerChoice.equals("காகம்"))
        ) {
            System.out.println("🎉 நீங்கள் வெற்றியாளர்கள்!");
        } else {
            System.out.println("😞 கணினி வென்றது!");
        }

        scanner.close();
    }
}
