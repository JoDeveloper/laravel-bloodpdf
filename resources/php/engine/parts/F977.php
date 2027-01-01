<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F977 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($l1 & 0xFFFFFFFF);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l1 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((($l5 === $l1))) { goto B15; }
$l6 = (namespace\__loadI32($l4));
if ((($l6 >= $l3))) { goto B14; }
$l4 = ($l4 + 4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((((($l0 + ((($l6 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 138) & 0xFFFFFFFF))) !== 1))) { continue 1; }
goto B13;
}
B15:
if ((($l5 === 0))) { goto B13; }
namespace\__storeI64($l2 + 8, 0);
return;
B14:
namespace\f48(74913630, 6);
namespace\__trap();
B13:
}
}
