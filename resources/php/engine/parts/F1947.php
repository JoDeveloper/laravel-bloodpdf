<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1947 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = ((($l2 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B10; } elseif ($t0 === 1) { goto B13; } elseif ($t0 === 2) { goto B12; } else { goto B11; }
B13:
$l3 = (namespace\__loadF64($l1));
$l4 = $l3;
$l5 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l6 = $l5;
goto B8;
B12:
$l4 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l3 = (namespace\__loadF64($l1));
$l5 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l6 = $l5;
goto B8;
B11:
if (((((int)(($l2 === 0))) === 0))) { goto B9; }
namespace\f48(1604102977, 55);
namespace\__trap();
B10:
$l3 = (namespace\__loadF64($l1));
$l5 = $l3;
$l4 = $l3;
$l6 = $l3;
goto B8;
B9:
if ((($l2 === 1))) { goto B7; }
if ((!((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
if ((($l2 === 3))) { goto B5; }
$l3 = (namespace\__loadF64($l1));
$l5 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l6 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l4 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
B8:
namespace\__storeF64($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
return;
B7:
namespace\f48(1604102977, 58);
namespace\__trap();
B6:
namespace\f48(1604102977, 61);
namespace\__trap();
B5:
namespace\f48(1604102977, 64);
namespace\__trap();
}
}
