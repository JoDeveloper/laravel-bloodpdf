<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1584 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l6 = 0;
$l7 = 0;
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B8; } elseif ($t0 === 1) { goto B9; } elseif ($t0 === 2) { goto B7; } else { goto B6; }
B9:
$l7 = 0;
if (((($l4 & 255) === 0))) { goto B6; }
$l3 = 0.0;
$l2 = (namespace\__fdiv($l2, (100.0))) * $l5;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B17; }
$l3 = $l2;
if ((($l2 != (0.0)))) { goto B17; }
$l3 = 0.0;
B17:
$l7 = \unpack('q', \pack('e', $l3))[1];
$l6 = 1;
goto B6;
B8:
$l7 = \unpack('q', \pack('e', $l2))[1];
$l6 = 1;
goto B6;
B7:
$l7 = 0;
if (((($l4 & 255) === 0))) { goto B6; }
$l8 = 0.0;
$l2 = $l2 + ((namespace\__fdiv($l3, (100.0))) * $l5);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B38; }
$l8 = $l2;
if ((($l2 != (0.0)))) { goto B38; }
$l8 = 0.0;
B38:
$l7 = \unpack('q', \pack('e', $l8))[1];
$l6 = 1;
B6:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l6);
}
}
