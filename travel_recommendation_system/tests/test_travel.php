<?php
use PHPUnit\Framework\TestCase;
include_once "../classes/TravelFactory.php";

class TravelTest extends TestCase {
    public function testLuxuryPackage() {
        $package = TravelFactory::createPackage("luxury");
        $this->assertEquals("Luxury Package: 5-star hotels, first-class flights, and premium tours.", $package->getDetails());
    }

    public function testBudgetPackage() {
        $package = TravelFactory::createPackage("budget");
        $this->assertEquals("Budget Package: Affordable stays, economy flights, and budget tours.", $package->getDetails());
    }
}
?>
