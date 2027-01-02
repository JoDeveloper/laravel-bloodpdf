<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F283 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0))) { goto B20; }
F284::run(($l4 + 24) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 64, $l6);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 24)));
$l7 = (namespace\__loadI64($l1 + 152));
$l8 = $l3;
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l8;
$l10 = ($l0 + 128) & 0xFFFFFFFF;
$l2 = ($l7 & 0xFFFFFFFF);
$l11 = ((($l3 > $l2)) ? $l3 : $l2);
$l12 = ($l4 + 184) & 0xFFFFFFFF;
$l13 = ((($l4 + 72) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l8;
if ((($l14 === $l11))) { goto B46; }
if ((($l14 !== $l9))) { goto B45; }
namespace\f48(1480359737, 17);
namespace\__trap();
B46:
if ((($l6 < 1))) { goto B20; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
goto B20;
B45:
$l8 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l2 = ($l14 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l1 + 144));
if ((($l14 === 0))) { goto B64; }
if ((((namespace\__loadI32((($l15 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF))) >= $l3))) { continue 1; }
B64:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l2;
if ((($l16 === 4294967295))) { continue 2; }
$l5 = $l16;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B80; }
$l17 = ($l15 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l17 + 26)) !== 1))) { goto B76; }
F285::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l16, ($l4 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 176)) === 0))) { goto B76; }
$l18 = (namespace\__loadI64($l4 + 200));
$t21 = namespace\__loadI32($l0 + 136);
F264::run($l0, $l16, $t21);
namespace\__fill($__bloodpdfEngineM, ($l4 + 72) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l12)));
$l19 = (namespace\__loadI64($l4 + 152));
if ((($l19 <= 0))) { goto B79; }
goto B78;
B80:
namespace\f48(828651315, 10);
namespace\__trap();
B79:
if ((($l19 !== -5764607523034234880))) { goto B77; }
B78:
namespace\f115($l13);
B77:
if ((($l18 < 1))) { goto B117; }
namespace\f64($l12);
B117:
namespace\__storeI328($l4 + 168, 0);
namespace\__storeI64($l4 + 160, -4294967296);
$t29 = namespace\f69($l10, 104, 1657302631);
namespace\__copy($__bloodpdfEngineM, $t29, ($l4 + 72) & 0xFFFFFFFF, 104);
B76:
$l2 = 4294967295;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B128; }
$l2 = (namespace\__loadI32($l17 + 4));
B128:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l16;
$l17 = ((int)(($l16 === 4294967295))) | ((int)(($l14 === $l5)));
$l20 = ($l15 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 !== 4294967295))) | $l17) & 1)) { continue 3; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B143; }
$l2 = (namespace\__loadI32($l20 + 8));
if ((($l2 !== 4294967295))) { continue 1; }
B143:
break;
}
F286::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l16);
$l2 = 4294967295;
$l5 = (namespace\__loadI64($l4 + 8));
$l16 = ((($l5 & 255) === 0)) ? 4294967295 : ((((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
continue 1;
}
break;
}
break;
}
B20:
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
}
}
