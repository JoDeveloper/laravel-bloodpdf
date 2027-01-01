<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1307 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 & 65535) !== 65535);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
if (($addr = $l0 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !__ltu64(($l1 & 65535), $t1);
if ($t2) { break 1; }
if (($addr = $l0 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI3216U((($t3 + ((($l1 & 65535) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t4;
return $s0;
} while (false);
do {
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t6 = (($l1 & 65535) >= $t5);
if ($t6) { break 1; }
$t7 = F275::run($l0, $l1);
$s0 = $t7;
return $s0;
} while (false);
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
return $t8 >> (1 & 31);
}
}
