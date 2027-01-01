<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F823 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l1 = 40;
$l2 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l2 === 0))) { goto B6; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B5; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l1) & 0xFFFFFFFF;
$t4 = namespace\__loadF64((($l4 + 4294967280) & 0xFFFFFFFF));
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if ((($t4 > ($t5 + (1.0))))) { goto B6; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = ((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) | $l3;
continue 1;
}
B6:
$l3 = 0;
B5:
return $l3;
}
}
