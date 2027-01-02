<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2466 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f175(($l4 + 120) & 0xFFFFFFFF, $l1, 1234680);
$l5 = (namespace\f188(($l4 + 120) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l4 + 120)) < 2))) { goto B10; }
namespace\f171(($l4 + 120) & 0xFFFFFFFF);
B10:
namespace\f175(($l4 + 64) & 0xFFFFFFFF, $l1, 1234272);
$l6 = (namespace\f188(($l4 + 64) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 64)) < 2))) { goto B19; }
namespace\f171(($l4 + 64) & 0xFFFFFFFF);
B19:
namespace\f175(($l4 + 8) & 0xFFFFFFFF, $l1, 1234248);
$l7 = (namespace\f188(($l4 + 8) & 0xFFFFFFFF, 0.8));
if ((((namespace\__loadI328U($l4 + 8)) < 2))) { goto B28; }
namespace\f171(($l4 + 8) & 0xFFFFFFFF);
B28:
$t9 = F189::run(1.0, $l5);
$t10 = $l3 * $l7;
$l3 = $t9;
$l5 = namespace\__fdiv($t10, $l3);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, ((($l6 + (0.5)) - ($l3 * (0.5))) * $l5) + $l2);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
