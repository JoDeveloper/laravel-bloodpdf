<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1031 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
if ((($l6 >= 65))) { goto B11; }
namespace\f65(($l7 + 80) & 0xFFFFFFFF, $l0);
$l9 = (namespace\__loadI64($l7 + 96));
namespace\__storeI64($l7 + 264, $l9);
$l10 = (namespace\__loadI64($l7 + 88));
namespace\__storeI64($l7 + 256, $l10);
namespace\__storeI64($l7 + 248, (namespace\__loadI64($l7 + 80)));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 0))) { goto B23; }
if ((($l9 < 1))) { goto B26; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B26:
$l8 = $l4 ^ 1;
goto B11;
B23:
namespace\f968(($l7 + 224) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF);
$l11 = (namespace\__loadI32($l7 + 224));
$l10 = (namespace\__loadI64($l7 + 232));
if ((($l10 !== 0))) { goto B37; }
$t9 = namespace\__loadI64($l7 + 240);
namespace\f315($l11, 0, $t9);
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B44; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B44:
$l8 = $l4 ^ 1;
goto B11;
B37:
$l8 = (F1785::run($l11, $l10, 1225424, 1, $l1, $l2, $l3, $l4, $l5, $l6)) & 255;
if ((($l8 === 2))) { goto B53; }
$t14 = namespace\__loadI64($l7 + 240);
namespace\f315($l11, $l10, $t14);
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B11; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
goto B11;
B53:
$l8 = (F1785::run($l11, $l10, 1225328, 0, $l1, $l2, $l3, $l4, $l5, $l6)) & 255;
if ((($l8 === 2))) { goto B66; }
$t19 = namespace\__loadI64($l7 + 240);
namespace\f315($l11, $l10, $t19);
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B11; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
goto B11;
B66:
$l8 = (F421::run($l11, 1225280));
if ((($l10 === 1))) { goto B81; }
if (((($l8 & 1) === 0))) { goto B81; }
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B86; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B86:
namespace\__zero24($l7 + 200);
$l8 = ($l11 + 24) & 0xFFFFFFFF;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l9))) { goto B97; }
if ((!((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B102; }
namespace\f95(($l7 + 200) & 0xFFFFFFFF, 32);
B102:
$t29 = namespace\__loadI32($l8);
$l12 = (namespace\__loadI64((($l8 + 16) & 0xFFFFFFFF)));
$l0 = (int)(($l12 < -6917529027641081856));
$t31 = namespace\__loadI64((($l8 + 8) & 0xFFFFFFFF));
namespace\f94(($l7 + 200) & 0xFFFFFFFF, ($l0) ? $l8 : $t29, ($l0) ? (((($l12 >> 56) & 255)) & 31) : $t31);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
B97:
$t32 = namespace\__loadI64($l7 + 240);
namespace\f315($l11, $l10, $t32);
$l8 = (namespace\__loadI32($l7 + 200));
$l9 = (namespace\__loadI64($l7 + 208));
F706::run(($l7 + 8) & 0xFFFFFFFF, (($l9 === 0)) ? 1299584 : $l8, $l9);
$l9 = (namespace\__loadI64($l7 + 24));
namespace\__storeI64($l7 + 144, $l9);
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 8)));
if ((((namespace\__loadI64($l7 + 216)) === 0))) { goto B132; }
namespace\f80($l8);
B132:
$l8 = (F1031::run(($l7 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF));
if ((($l9 < 1))) { goto B140; }
namespace\f64(($l7 + 128) & 0xFFFFFFFF);
B140:
$l8 = $l8 ^ 1;
goto B11;
B81:
$t42 = namespace\__loadI64($l7 + 240);
namespace\f315($l11, $l10, $t42);
if (((((namespace\f66(($l7 + 248) & 0xFFFFFFFF, 1235928)) & 1) === 0))) { goto B150; }
if (((((namespace\f923(($l7 + 248) & 0xFFFFFFFF, 1245272)) & 1) === 0))) { goto B150; }
$l9 = (namespace\__loadI64($l7 + 264));
$t48 = namespace\__loadI64($l7 + 256);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t48;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B10; }
namespace\f67(($l7 + 56) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF, 1, $l10);
$l9 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 120, $l9);
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l7 + 104, (namespace\__loadI64($l7 + 56)));
namespace\f65(($l7 + 32) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 192, (namespace\__loadI64($l7 + 48)));
namespace\__storeI64($l7 + 184, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 176, (namespace\__loadI64($l7 + 32)));
if ((($l9 < 1))) { goto B179; }
namespace\f64(($l7 + 104) & 0xFFFFFFFF);
B179:
namespace\f968(($l7 + 152) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
if (((((namespace\f66(($l7 + 176) & 0xFFFFFFFF, 1235928)) & 1) === 0))) { goto B187; }
$l10 = (namespace\__loadI64($l7 + 160));
$l0 = (namespace\__loadI32($l7 + 152));
goto B186;
B187:
$l0 = (namespace\__loadI32($l7 + 152));
$l10 = (namespace\__loadI64($l7 + 160));
if ((($l10 === 0))) { goto B185; }
if (((((F421::run($l0, 1225280)) & 1) === 0))) { goto B185; }
B186:
$t66 = namespace\__loadI64($l7 + 168);
namespace\f315($l0, $l10, $t66);
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B209; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B209:
$l8 = (F1031::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l7 + 192)) < 1))) { goto B11; }
namespace\f64(($l7 + 176) & 0xFFFFFFFF);
goto B11;
B185:
$l9 = -1;
$l12 = (namespace\__loadI64($l7 + 168));
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l10 === $l9))) { goto B227; }
if (((F421::run($l8, 1225328)) & 1)) { goto B233; }
$l8 = ($l8 + 24) & 0xFFFFFFFF;
if (((((F421::run(($l8 + 4294967272) & 0xFFFFFFFF, 1225424)) & 1) === 0))) { continue 1; }
B233:
break;
}
namespace\f315($l0, $l10, $l12);
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B245; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B245:
$l8 = (F1031::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l7 + 192)) < 1))) { goto B11; }
namespace\f64(($l7 + 176) & 0xFFFFFFFF);
goto B11;
B227:
namespace\f315($l0, $l10, $l12);
if ((((namespace\__loadI64($l7 + 192)) < 1))) { goto B260; }
namespace\f64(($l7 + 176) & 0xFFFFFFFF);
B260:
$l8 = (F1786::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5));
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B11; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
goto B11;
B150:
$l8 = (F1786::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5));
if ((((namespace\__loadI64($l7 + 264)) < 1))) { goto B11; }
namespace\f64(($l7 + 248) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l7 + 272) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
B10:
namespace\f45(1100380806, 125);
namespace\__trap();
}
}
