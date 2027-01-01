<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F944 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 32, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 40, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 48, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l1 + 56, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l2 = 0;
$l0 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 4))) { goto B35; }
$l2 = 4;
goto B34;
B35:
$t10 = (namespace\__loadI328U((($l0 + 12) & 0xFFFFFFFF)));
if ($t10 === 0) { goto B33; } elseif ($t10 === 1) { goto B34; } else { goto B41; }
B41:
if (((((int)(((namespace\__loadF64($l0)) > (0.0)))) === 0))) { goto B33; }
B34:
$s0 = (int)((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)));
return $s0;
B33:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
return $s0;
}
}
