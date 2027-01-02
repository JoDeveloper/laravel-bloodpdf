<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F874 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$l3 = (namespace\__loadI328U($l0));
$t1 = namespace\__loadI328U($l1);
if ((($l3 !== $t1))) { goto B3; }
$l2 = 1;
if ((($l3 !== 6))) { goto B3; }
$l2 = 0;
$t4 = namespace\__loadI328U($l0 + 1);
$t5 = namespace\__loadI328U($l1 + 1);
if ((($t4 !== $t5))) { goto B3; }
$t7 = namespace\__loadI328U($l0 + 2);
$t8 = namespace\__loadI328U($l1 + 2);
$l2 = (int)((($t7 & 255) === $t8));
B3:
return $l2;
}
}
