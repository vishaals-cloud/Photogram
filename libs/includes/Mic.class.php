<?
class Mic
{
    private $brand;
    private $color;
    public $price;
    public $model;
    public $usb_port;
    public function __construct($brand)
    {
        print("Object is constructed\n");
        $this->brand = $brand;
    }
    public function get_brand()
    {
        return $this->brand;
    }
    public function set_color($color)
    {
        $this->color = $color;
    }
    public function get_color()
    {
        return $this->color;
    }
}