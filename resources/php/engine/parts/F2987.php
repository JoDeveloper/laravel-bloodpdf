<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2987 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l0 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B11; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
F630::run($l0);
$l0 = ($l0 + 112) & 0xFFFFFFFF;
continue 1;
}
B11:
namespace\f85($l2);
}
}
