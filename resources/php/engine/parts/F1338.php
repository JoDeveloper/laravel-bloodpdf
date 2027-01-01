<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1338 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B17; }
$l4 = (namespace\__loadI328S((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l4 !== 32))) { goto B22; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = 1;
continue 1;
B22:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(4294967295)))) { goto B16; }
F120::run($l2, $l1, $l3);
$l4 = (namespace\__loadI32($l2));
if ((($l4 !== 173))) { goto B34; }
namespace\__storeI3216($l0, 0);
goto B15;
B34:
$l3 = (namespace\__loadI64($l2 + 8));
$t10 = F1927::run($l4);
$l8 = ((((int)(((($l4 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & $t10) & ((int)(((($l4 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l8;
if ((((($l4 + 4294959090) & 0xFFFFFFFF) > 4294967293))) { continue 1; }
$l4 = (F1019::run($l4)) & 255;
if ((($l4 > 9))) { goto B48; }
if ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 524)) { continue 1; }
B48:
break;
}
namespace\__storeI3216($l0, 0);
goto B15;
B17:
namespace\__storeI328($l0 + 1, $l7 & 1);
namespace\__storeI328($l0, $l8 & 1);
goto B15;
B16:
namespace\__storeI3216($l0, 0);
B15:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
