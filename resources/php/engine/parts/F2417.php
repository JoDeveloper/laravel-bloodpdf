<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2417 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
$l4 = 1;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l0 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l3))) { goto B16; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
if ((($l1 === $l3))) { goto B8; }
if (((namespace\__loadI32($l0)))) { goto B28; }
namespace\__storeI32($l0, 1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
B28:
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B16:
if ((($l1 === $l3))) { goto B9; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
if ((($l7 === 0))) { continue 1; }
break;
}
$l6 = $l4 & 1;
$l5 = 1;
$l4 = 0;
if (($l6)) { continue 1; }
B13:
break;
}
return;
B9:
namespace\f48(686485517, 8);
namespace\__trap();
B8:
namespace\f48(686485517, 40);
namespace\__trap();
}
}
