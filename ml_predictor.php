<?php
class MLPredictor {
    private $apiUrl = 'http://localhost:5000/predict';
    
    public function predictSlot($slotId) {
        // Get current time information
        $currentHour = date('G');
        $currentDayOfWeek = date('w');
        $isWeekend = (date('w') == 0 || date('w') == 6) ? 1 : 0;
        
        // Prepare data for ML API
        $data = [
            'hour' => $currentHour,
            'day_of_week' => $currentDayOfWeek,
            'is_weekend' => $isWeekend,
            'slot_id' => $slotId
        ];
        
        // Send request to ML API
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($data))
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200) {
            return json_decode($response, true);
        }
        
        return ['success' => false, 'error' => 'API not available'];
    }
}
?>