<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1508 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } else { break 4; }
} while (false);
$l7 = 0;
$t1 = (($l4 & 255) === 0);
if ($t1) { break 3; }
$l3 = 0.0;
do {
$l2 = (__fdiv($l2, (100.0))) * $l5;
$t2 = (((int)(($l2 >= (0.0)))) === 0);
if ($t2) { break 1; }
$l3 = $l2;
$t3 = ($l2 != (0.0));
if ($t3) { break 1; }
$l3 = 0.0;
} while (false);
$l7 = \unpack('q', \pack('e', $l3))[1];
$l6 = 1;
break 3;
} while (false);
$l7 = \unpack('q', \pack('e', $l2))[1];
$l6 = 1;
break 2;
} while (false);
$l7 = 0;
$t4 = (($l4 & 255) === 0);
if ($t4) { break 1; }
$l8 = 0.0;
do {
$l2 = $l2 + ((__fdiv($l3, (100.0))) * $l5);
$t5 = (((int)(($l2 >= (0.0)))) === 0);
if ($t5) { break 1; }
$l8 = $l2;
$t6 = ($l2 != (0.0));
if ($t6) { break 1; }
$l8 = 0.0;
} while (false);
$l7 = \unpack('q', \pack('e', $l8))[1];
$l6 = 1;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
}
}
