<?php
#██╗░░██╗██╗██████╗░░█████╗░████████╗███████╗░█████╗░███╗░░░███╗
#██║░░██║██║██╔══██╗██╔══██╗╚══██╔══╝██╔════╝██╔══██╗████╗░████║
#███████║██║██████╔╝██║░░██║░░░██║░░░█████╗░░███████║██╔████╔██║
#██╔══██║██║██╔══██╗██║░░██║░░░██║░░░██╔══╝░░██╔══██║██║╚██╔╝██║
#██║░░██║██║██║░░██║╚█████╔╝░░░██║░░░███████╗██║░░██║██║░╚═╝░██║
#╚═╝░░╚═╝╚═╝╚═╝░░╚═╝░╚════╝░░░░╚═╝░░░╚══════╝╚═╝░░╚═╝╚═╝░░░░░╚═╝
namespace breaker;

use pocketmine\block\Block;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\Item;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;

class Main extends PluginBase implements Listener
{

    private $breaker;
    private $block;

    public function onEnable(){
		$this -> getServer() -> getPluginManager() -> registerEvents($this, $this);

		@mkdir($this->getDataFolder());
        if(!file_exists($this->getDataFolder()."recompense.yml")){
            $this->saveResource('recompense.yml');
        }
		$this->breaker = new Config($this->getDataFolder().'recompense.yml', Config::YAML);
		
        @mkdir($this->getDataFolder());
        if(!file_exists($this->getDataFolder()."config.yml")){
            $this->saveResource('config.yml');
        }
		$this->block = new Config($this->getDataFolder().'config.yml', Config::YAML);
    }
  
    public function getAll() : array{
        $all = $this->breaker->getAll();
        return $all;
    }
    public function TotalChance(): int{
        $LuckTotal = 0;
        foreach($this->getAll() as $item => $luck){
            $LuckTotal = $LuckTotal + $luck["chance"];
        }
        return $LuckTotal;
    }
    public function getItem(array $drop): Item{
        $result = Item ::get($drop[0], $drop[1]);
        return $result;
    }
    public function ChanceResultat($player) {
        $random = mt_rand(1, $this->TotalChance());
        $Depart = 0;
        $resteavant = $this->TotalChance();
        foreach($this->getAll() as $item => $drop){

            $Depart = $Depart + $drop["chance"];
            $resteapres = $Depart - $random;

            if(abs($resteapres) < $resteavant ){
                $resteavant = abs($resteapres);
                $drops = $this->getItem($drop["item"]);
                $messages = $drop["message"];
            }
        }
        $player->sendMessage($messages);
        return $drops;
    }
    public function onInteract(PlayerInteractEvent $event){
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $item = $event->getItem();

        $CobbleCompress = $this->block->get("cobblebreaker");
        $ItemCompress = $this->block->get("itemcompress");
        if($CobbleCompress === $block->getId() . ":". $block->getDamage() and $ItemCompress === $item->getId() . ":" . $item->getDamage()) {
            $player->getInventory()->removeItem(Item::get($item->getId(),$item->getDamage(), 1));
            $player -> getInventory() -> addItem($this -> ChanceResultat($player));
        }elseif($CobbleCompress === $block->getId() . ":". $block->getDamage()){
            $player->sendMessage($this->block->get("messagenocompress"));
        }
    }
}