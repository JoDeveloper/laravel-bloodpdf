<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2377 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32(0 + 1299592));
$l5 = (namespace\__loadI64(0 + 1298000));
F57::run(($l3 + 8) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$l6 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l3, $l6);
if ((($l6 === 0))) { goto B15; }
namespace\__storeI64(0 + 1299360, 0);
B15:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B24; }
$l6 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l6) ? $v64 : namespace\__add64($l1, $l6))), 4294967296))) { goto B24; }
if (($l1)) { goto B30; }
if (($l2)) { goto B23; }
B30:
F167::run(($l3 + 104) & 0xFFFFFFFF, $l0);
if (((namespace\__loadI328U($l3 + 104)))) { goto B37; }
$l7 = 4294967295;
goto B20;
B37:
$l8 = ($l3 + 112) & 0xFFFFFFFF;
$l7 = 4294967295;
if ((((namespace\__loadI64($l3 + 424)) === $l6))) { goto B22; }
goto B21;
B24:
F51::run(649050549, 4294967295);
namespace\__trap();
B23:
F51::run(649050549, 4294967295);
namespace\__trap();
B22:
$l7 = (namespace\__loadI32($l3 + 440));
$t13 = namespace\__loadI32($l3 + 416);
F2073::run($l1, $l6, ($l2) ? $t13 : 1299584, $l6);
B21:
F173::run($l8);
B20:
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B64; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B69; }
namespace\__storeI64(0 + 1298000, $l5);
goto B68;
B69:
F55::run($l5);
B68:
if (($l4)) { goto B64; }
F56::run();
B64:
F58::run(($l3 + 8) & 0xFFFFFFFF);
$t19 = namespace\__loadI64(0 + 1299360);
$l6 = (namespace\__loadI64($l3));
if ((($t19 === $l6))) { goto B83; }
namespace\__storeI64(0 + 1299360, $l6);
B83:
$__bloodpdfEngineG0 = ($l3 + 448) & 0xFFFFFFFF;
return $l7;
}
}
