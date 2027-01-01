<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1177 {
public static function run($l0, $l1, $l2) {
if ((((namespace\__loadI328U($l2 + 3051)) !== 1))) { goto B1; }
$t2 = namespace\__loadF64($l2 + 2808);
$s0 = (F1347::run($l0, $l1, $t2));
return $s0;
B1:
if ((((namespace\__loadI328U($l2 + 3050)) !== 1))) { goto B10; }
$t6 = namespace\__loadF64($l2 + 2816);
$t7 = namespace\__loadF64($l2 + 2808);
$s0 = ((\floor((($t6 * (\floor(((($t7 * (1.3333333333333333)) * (64.0)) + (0.5))))) + (1.0E-9)))) * (0.015625)) * (0.75);
return $s0;
B10:
return ((\floor(((((namespace\__loadF64($l2 + 2816)) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
}
}
