<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2547 {
public static function run($l0) {
$l1 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = 0;
$l2 = (namespace\__loadI64($l0 + 448));
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$l3 = (namespace\__loadI64($l0 + 280));
$l4 = (namespace\__loadI32($l0 + 440));
$l5 = (namespace\__loadI32((($l4 + 4) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
$l6 = (namespace\__loadI64($l0 + 400));
$l7 = (namespace\__loadI32($l0 + 272));
$l5 = (namespace\__loadI3216U((((($l7 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B12; }
$l8 = (namespace\__loadI32($l0 + 392));
$l0 = ($l8 + ((($l5 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l0 + 16));
$t12 = namespace\__loadI64($l0 + 8);
$l5 = (int)(($l9 < -6917529027641081856));
if ((((($l5) ? (((($l9 >> 56) & 255)) & 31) : $t12) !== 4))) { goto B14; }
$t14 = namespace\__loadI32($l0);
$l0 = ($l5) ? $l0 : $t14;
if ((((namespace\__loadI32($l0)) !== 2036625250))) { goto B44; }
$s0 = 2;
return $s0;
B44:
if ((($l2 === 2))) { goto B14; }
if ((((namespace\__loadI32($l0)) !== 1819112552))) { goto B14; }
$l0 = (namespace\__loadI32((($l4 + 8) & 0xFFFFFFFF)));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l0 = (namespace\__loadI3216U((((($l7 + ((($l0 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B10; }
$l0 = ($l8 + ((($l0 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l0 + 16));
$t25 = namespace\__loadI64($l0 + 8);
$l5 = (int)(($l2 < -6917529027641081856));
if ((((($l5) ? (((($l2 >> 56) & 255)) & 31) : $t25) !== 4))) { goto B14; }
$t27 = namespace\__loadI32($l0);
if ((((namespace\__loadI32((($l5) ? $l0 : $t27))) !== 2036625250))) { goto B14; }
$l1 = 3;
B14:
$s0 = $l1;
return $s0;
B13:
namespace\f48(214085396, 11);
namespace\__trap();
B12:
namespace\f48(214085396, 20);
namespace\__trap();
B11:
namespace\f48(214085396, 45);
namespace\__trap();
B10:
namespace\f48(214085396, 55);
namespace\__trap();
}
}
