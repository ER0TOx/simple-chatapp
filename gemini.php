<?php
class gemini {

    private $url;

    function __construct($model, $key)
    {
        $this->url = "https://generativelanguage.googleapis.com/v1beta/models/$model:generateContent?key=$key";
    }

    function chat($prompt) {
        $data = array(
            "contents" => array(
                array(
                    "role" => "user",
                    "parts" => array(
                        array(
                            "text" => $prompt
                        )
                    )
                )
            )
        );

        $channel = curl_init($this->url);
        curl_setopt($channel, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($channel, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
        curl_setopt($channel, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($channel);
        if (curl_errno($channel)) {
            echo "ERROR: " . curl_error($channel);
        }
        curl_close($channel);
        
        $result = json_decode($response, true);

        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            echo $result['candidates'][0]['content']['parts'][0]['text'] . "\n";
        } else {
            echo print_r($result, true) . "\n";
        }
    }



}
?>