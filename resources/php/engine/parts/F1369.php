<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1369 {
public static function run($l0, $l1) {
$l3 = 0;
$l2 = (namespace\__loadI328U($l1 + 3049));
if ((($l2 !== 2))) { goto B3; }
$l3 = 0;
if ((((namespace\__loadF64($l1 + 2952)) < (0.0)))) { goto B2; }
B3:
$l3 = $l2;
B2:
$t4 = namespace\__loadI32($l1 + 1952);
$t5 = namespace\__loadI64((($l1 + 1960) & 0xFFFFFFFF));
$t6 = namespace\__loadI3216U($l1 + 3012);
$t7 = namespace\__loadF64($l1 + 2960);
return (F1172::run($l0, $t4, $t5, $t6, $l3, $t7));
}
}
