<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F114 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
$t0 = ((($l1 + 4294967264) & 0xFFFFFFFF) < 95);
if ($t0) { break 1; }
$t1 = ((($l1 + 4294967136) & 0xFFFFFFFF) < 96);
if ($t1) { break 1; }
__storeI64($l2 + 104, 85851371158307102);
__storeI64($l2 + 96, 80784933248696659);
__storeI64($l2 + 88, 2322170074542244572);
__storeI64($l2 + 80, 2311507775263481885);
__storeI64($l2 + 72, 2313759600846307709);
__storeI64($l2 + 64, 95173971336503344);
__storeI64($l2 + 56, 199882560109551654);
__storeI64($l2 + 48, 2314288985630449836);
__storeI64($l2 + 24, 7589536547567804060);
__storeI64($l2 + 16, -7234300970759973484);
__storeI64($l2 + 8, -7813022362105050487);
__storeI64($l2, -8608764254683430272);
__storeI3216($l2 + 116, 10003);
__storeI32($l2 + 112, 549060912);
$l3 = 42;
__storeI328($l2 + 34, 42);
__storeI3216($l2 + 32, 21577);
$t2 = ($l1 === 10004);
if ($t2) { break 2; }
$l3 = 63;
$t3 = ($l1 > 65535);
if ($t3) { break 2; }
$l4 = 4294967295;
$l5 = ($l2 + 48) & 0xFFFFFFFF;
$l6 = 35;
$l7 = $l1 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === 0);
if ($t4) { break 3; }
$l6 = __add64($l6, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t5 = __loadI3216U($l5);
$l1 = $t5;
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$t6 = ($l1 !== $l7);
if ($t6) { continue 1; }
break;
}
$t7 = __loadI328U((($l2 + $l4) & 0xFFFFFFFF));
$l1 = $t7;
} while (false);
$l5 = $l1 & 255;
$t8 = ((($l5 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t8) { break 2; }
$t9 = ($l5 === 92);
if ($t9) { break 2; }
$l3 = $l1;
} while (false);
$t10 = (((($l3 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t10) { break 2; }
$l1 = $l3;
break 3;
} while (false);
F88::run($l0, 92);
break 2;
} while (false);
F88::run($l0, 92);
F88::run($l0, (($l3 & 192) >> (6 & 31)) | 48);
F88::run($l0, (($l3 >> (3 & 31)) & 7) | 48);
$l1 = ($l3 & 7) | 48;
} while (false);
F88::run($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
