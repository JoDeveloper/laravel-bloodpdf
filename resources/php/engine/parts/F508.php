<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F508 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } else { break 4; }
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l3 = 1;
break 3;
} while (false);
$l4 = 0;
$t3 = ($l2 < (0.0));
if ($t3) { break 2; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = \unpack('q', \pack('e', ($l2 * (__fdiv($t4, (100.0))))))[1];
$l3 = 1;
break 2;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
do {
$t6 = (((int)(($l2 < (0.0)))) === 0);
if ($t6) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l5 == (0.0)));
$l4 = ($l1) ? $t7 : 0;
$l3 = $l1;
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = \unpack('q', \pack('e', ($t8 + ($l2 * (__fdiv($l5, (100.0)))))))[1];
$l3 = 1;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
}
}
