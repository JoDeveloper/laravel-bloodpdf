<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1926 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = ((($l1 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B10; } elseif ($t0 === 1) { goto B13; } elseif ($t0 === 2) { goto B12; } else { goto B11; }
B13:
$l2 = (namespace\__loadI3216U((($l0 + 2) & 0xFFFFFFFF)));
$l3 = $l2;
$l4 = (namespace\__loadI3216U($l0));
$l5 = $l4;
goto B8;
B12:
$l4 = (namespace\__loadI3216U((($l0 + 4) & 0xFFFFFFFF)));
$l5 = (namespace\__loadI3216U($l0));
$l2 = (namespace\__loadI3216U((($l0 + 2) & 0xFFFFFFFF)));
$l3 = $l2;
goto B8;
B11:
if (((((int)(($l1 === 0))) === 0))) { goto B9; }
namespace\f48(1477733473, 55);
namespace\__trap();
B10:
$l2 = (namespace\__loadI3216U($l0));
$l4 = $l2;
$l3 = $l2;
$l5 = $l2;
goto B8;
B9:
if ((($l1 === 1))) { goto B7; }
if ((!((2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
if ((($l1 === 3))) { goto B5; }
$l5 = (namespace\__loadI3216U($l0));
$l3 = (namespace\__loadI3216U((($l0 + 2) & 0xFFFFFFFF)));
$l2 = (namespace\__loadI3216U((($l0 + 6) & 0xFFFFFFFF)));
$l4 = (namespace\__loadI3216U((($l0 + 4) & 0xFFFFFFFF)));
B8:
$s0 = (((($l4 & 65535) << (32 & 63)) | ($l2 << (48 & 63))) | (($l3 & 65535) << (16 & 63))) | ($l5 & 65535);
return $s0;
B7:
namespace\f48(1477733473, 58);
namespace\__trap();
B6:
namespace\f48(1477733473, 61);
namespace\__trap();
B5:
namespace\f48(1477733473, 64);
namespace\__trap();
}
}
