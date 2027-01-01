<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1278 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = $l4;
$t2 = namespace\__loadI32($l0);
$l5 = ($l3) ? $l0 : $t2;
$l0 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 0;
if ((($l2 === 0))) { goto B15; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((($l3 <= 215))) { continue 1; }
break;
}
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI64($l1 + 16, $l4);
namespace\__storeI32($l1 + 8, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = (F703::run(($l1 + 8) & 0xFFFFFFFF));
if ((((($l0 + 4294959062) & 0xFFFFFFFF) < 5))) { goto B32; }
if ((((($l0 + 4294959002) & 0xFFFFFFFF) < 4))) { goto B32; }
if ((((($l0 + 4294959090) & 0xFFFFFFFF) < 2))) { goto B32; }
if ((($l0 === 1564))) { goto B32; }
if ((($l0 !== 1114112))) { continue 1; }
goto B15;
}
B32:
$l6 = 1;
B15:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l6;
}
}
