<?php
interface TravelAPIInterface {
    public function getExternalPackages();
}

class ThirdPartyAPI {
    public function fetchPackages() {
        return [
            ["name" => "Luxury Dubai", "price" => 4500],
            ["name" => "Budget India", "price" => 800]
        ];
    }
}

class TravelAPIAdapter implements TravelAPIInterface {
    private $thirdPartyAPI;

    public function __construct(ThirdPartyAPI $api) {
        $this->thirdPartyAPI = $api;
    }

    public function getExternalPackages() {
        return $this->thirdPartyAPI->fetchPackages();
    }
}
?>
