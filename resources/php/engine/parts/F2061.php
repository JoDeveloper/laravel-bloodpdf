<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2061 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((((namespace\__loadI328U($l1 + 396)) === 1))) { goto B6; }
namespace\__storeI328($l1 + 396, 1);
$l2 = (namespace\__loadI64($l0 + 152));
$l3 = 0;
$l4 = 27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B6; }
$l5 = ((namespace\__loadI32($l0 + 144)) + $l4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l5 + 4294967295) & 0xFFFFFFFF))) !== 1))) { goto B19; }
if (((((namespace\__loadI328U($l5)) & 1) === 0))) { goto B19; }
if ((((namespace\__loadI32((($l5 + 4294967285) & 0xFFFFFFFF))) === 0))) { goto B19; }
F2062::run($l0, $l3, $l1);
B19:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B6:
}
}
