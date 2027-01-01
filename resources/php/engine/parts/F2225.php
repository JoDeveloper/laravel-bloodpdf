<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2225 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
F98::run($l1, 1094824, 3);
__storeI328($l0 + 54, 1);
} while (false);
do {
do {
if (($addr = $l0 + 53) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 !== $l2);
if ($t5) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 == $l3);
if ($t7) { break 2; }
} while (false);
F98::run($l1, 1061517, 2);
F726::run($l1, $l2);
F99::run($l1, 32);
F1456::run($l1, $l3);
F98::run($l1, 1094175, 4);
__storeI32($l0 + 48, $l2);
__storeI328($l0 + 53, 1);
__storeF64($l0 + 24, $l3);
} while (false);
}
}
