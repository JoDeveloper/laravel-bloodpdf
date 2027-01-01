<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F750 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
if (((namespace\__loadI328U($l1 + 916)))) { goto B4; }
$l2 = (namespace\__loadF64($l1 + 864));
if ((($l2 <= (0.0)))) { goto B4; }
namespace\__storeI64($l0 + 8, -4481700220488384512);
$l3 = (namespace\__loadF64($l1 + 808));
$t5 = namespace\__loadF64($l1 + 840);
namespace\__storeF64($l0 + 16, namespace\__fdiv((($l3 + $t5) - $l3), $l2));
namespace\__storeF64($l0, $l3 + (namespace\__fdiv(($l3 - $l3), $l2)));
$l3 = 2000000000.0;
goto B3;
B4:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l0 + 16, -4616189618054758400);
$l3 = -1.0;
B3:
namespace\__storeF64($l0 + 24, $l3);
}
}
