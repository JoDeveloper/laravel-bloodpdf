<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2359 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l3 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1) === 0))) { goto B2; }
$t3 = namespace\__loadI32($l1);
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (int)(($l3 < -6917529027641081856));
$t5 = namespace\__loadI64($l1 + 8);
namespace\f98($l0, ($l4) ? $l1 : $t3, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t5);
F1773::run($l0, $l2);
B2:
}
}
