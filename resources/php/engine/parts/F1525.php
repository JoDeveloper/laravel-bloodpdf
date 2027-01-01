<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1525 {
public static function run($l0) {
$l2 = 0;
$l1 = 1;
if (((namespace\__loadI32($l0 + 72)))) { goto B3; }
if (((namespace\__loadI32($l0 + 80)))) { goto B3; }
$l2 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t5) !== 0))) { goto B3; }
$l2 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
$t8 = namespace\__loadI64((($l0 + 32) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t8) !== 0));
B3:
return $l1;
}
}
