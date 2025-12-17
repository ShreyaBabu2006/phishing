@RestController
public class MessageAPI {

    @GetMapping("/api/status")
    public String status() {
        return "Java backend running";
    }
}
