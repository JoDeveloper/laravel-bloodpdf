<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F184 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l1 = 0;
$t1 = ((namespace\__loadI328U($l0)) + 4294967293) & 0xFFFFFFFF;
if ($t1 === 0) { goto B7; } elseif ($t1 === 1) { goto B6; } elseif ($t1 === 2) { goto B5; } else { goto B4; }
B7:
$l1 = (namespace\__loadI64($l0 + 24));
$t3 = namespace\__loadI64($l0 + 16);
$s0 = (($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t3;
return $s0;
B6:
$s0 = (namespace\__loadI64($l0 + 16));
return $s0;
B5:
$l1 = (namespace\__loadI64($l0 + 40));
$l2 = (namespace\__loadI64($l0 + 16));
$l1 = ((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l1 : $l2;
B4:
return $l1;
}
}
