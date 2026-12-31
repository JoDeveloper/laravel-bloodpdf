<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F936 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
do {
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } else { break 6; }
} while (false);
$t1 = (($l4 & 255) === 0);
if ($t1) { break 3; }
$l7 = 1;
$l2 = (__fdiv($l2, (100.0))) * $l5;
$t2 = ($l2 < (0.0));
if ($t2) { break 5; }
$l8 = \unpack('q', \pack('e', $l2))[1];
$t3 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t3) { break 5; }
$l6 = (($l2 > (0.0))) ? $l8 : 0;
break 5;
} while (false);
$l6 = \unpack('q', \pack('e', $l2))[1];
$l7 = 1;
break 4;
} while (false);
$t4 = $l4 & 255;
if ($t4) { break 2; }
} while (false);
$l7 = 0;
break 2;
} while (false);
$l7 = 1;
$l2 = $l2 + ((__fdiv($l3, (100.0))) * $l5);
$t5 = ($l2 < (0.0));
if ($t5) { break 1; }
$l8 = \unpack('q', \pack('e', $l2))[1];
$t6 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t6) { break 1; }
$l6 = (($l2 > (0.0))) ? $l8 : 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l7);
}
}
