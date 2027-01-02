<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2059 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if (((((int)(($l2 === 0))) === 0))) { goto B8; }
$l4 = 0;
goto B7;
B8:
$t3 = namespace\__loadI32($l1);
$l1 = ($l3) ? $l1 : $t3;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B24; }
$l4 = 1;
$l6 = $l5;
goto B6;
B24:
$l4 = 0;
$l3 = (namespace\__loadI328U($l1));
if (((((($l3 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) { goto B7; }
$l6 = 0;
$l7 = ((($l3 + 4294967248) & 0xFFFFFFFF)) & 255;
if ((namespace\__ltu64((namespace\__divu64(($l7 ^ -1), 10)), $l5))) { goto B6; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = namespace\__add64(((\is_int($v64 = $l5 * 10) ? $v64 : namespace\__mul64($l5, 10))), $l7);
continue 1;
}
B7:
$l6 = 0;
B6:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l4);
}
}
