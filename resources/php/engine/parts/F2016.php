<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2016 {
public static function run($l0, $l1) {
$l3 = 0.0;
$l4 = 0.0;
$l2 = (namespace\__loadF64($l1));
if ((((namespace\__loadI328U($l1 + 32)) !== 1))) { goto B6; }
$l2 = (F2032::run($l2));
$l3 = (F2032::run((namespace\__loadF64($l1 + 8))));
$l4 = (F2032::run((namespace\__loadF64($l1 + 16))));
goto B5;
B6:
$l4 = (namespace\__loadF64($l1 + 16));
$l3 = (namespace\__loadF64($l1 + 8));
B5:
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l2);
}
}
