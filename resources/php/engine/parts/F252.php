<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F252 {
public static function run($l0, $l1) {
$l2 = 0;
if (((($l1 & 65535) !== 65535))) { goto B2; }
$s0 = 0;
return $s0;
B2:
$t1 = namespace\__loadI32($l0 + 40);
$l2 = (namespace\__loadI64($l0 + 48));
$t3 = namespace\__loadI6432U($l0 + 704);
$t4 = namespace\__loadI6416U($l0 + 774);
$t5 = namespace\__loadI6416U($l0 + 772);
return (F1553::run((($l2 === 0)) ? 1299584 : $t1, $l2, $t3, $t4, $t5, $l1 & 65535));
}
}
