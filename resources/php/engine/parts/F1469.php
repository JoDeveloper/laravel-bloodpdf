<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1469 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } else { break 4; }
} while (false);
$l7 = \unpack('q', \pack('e', $l2))[1];
$l6 = 1;
break 3;
} while (false);
$l7 = 0;
$t1 = (($l4 & 255) === 0);
if ($t1) { break 2; }
$t2 = F152::run(0.0, (__fdiv($l2, (100.0))) * $l5);
$l7 = \unpack('q', \pack('e', $t2))[1];
$l6 = 1;
break 2;
} while (false);
$l7 = 0;
$t3 = (($l4 & 255) === 0);
if ($t3) { break 1; }
$t4 = F152::run(0.0, $l2 + ((__fdiv($l3, (100.0))) * $l5));
$l7 = \unpack('q', \pack('e', $t4))[1];
$l6 = 1;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
}
}
