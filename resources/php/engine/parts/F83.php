<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F83 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
if ((($l3 === 0))) { goto B3; }
$l5 = ($l5 + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3; }
$t2 = namespace\__loadI3216U((($l5 + 4294967294) & 0xFFFFFFFF));
$l7 = (F1908::run($l0, $l1, $l2, $l3, $l4, $t2));
if (((($l7 & 65535) !== 3))) { goto B13; }
$l7 = 1;
goto B12;
B13:
if (((((($l7 + 4294967295) & 0xFFFFFFFF) & 65535) > 1))) { goto B11; }
$l7 = 0;
B12:
namespace\__storeI328($l5, $l7);
B11:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 28) & 0xFFFFFFFF;
continue 1;
}
B3:
}
}
