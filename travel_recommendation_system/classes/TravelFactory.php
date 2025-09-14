<?php
class TravelFactory {
    public static function createPackage($type) {
        switch ($type) {
            case 'luxury':
                return new LuxuryPackage();
            case 'budget':
                return new BudgetPackage();
            default:
                return null;
        }
    }
}

class LuxuryPackage {
    public function getDetails() {
        return "Luxury Package: 5-star hotels, first-class flights, and premium tours.";
    }
}

class BudgetPackage {
    public function getDetails() {
        return "Budget Package: Affordable stays, economy flights, and budget tours.";
    }
}
?>
