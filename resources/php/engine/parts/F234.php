<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F234 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI328U($l1)) !== 4))) { goto B14; }
$l3 = (F184::run($l1));
if ((($l3 === 0))) { goto B14; }
$l4 = ((($l3 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l3 : 64;
$l5 = namespace\__u64tof(((\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1))));
$l6 = (int)(($l3 === 1));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l3))) { goto B14; }
$l7 = 0.0;
if (($l6)) { goto B31; }
$l7 = namespace\__fdiv((namespace\__u64tof($l3)), $l5);
B31:
F193::run(($l2 + 96) & 0xFFFFFFFF, $l1, $l3);
$l8 = (namespace\__loadI328U($l2 + 96));
if ((($l8 !== 5))) { goto B39; }
namespace\f182(($l2 + 336) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1233696);
$l9 = (F233::run(($l2 + 336) & 0xFFFFFFFF, $l7));
if ((((namespace\__loadI328U($l2 + 336)) < 2))) { goto B47; }
namespace\f178(($l2 + 336) & 0xFFFFFFFF);
B47:
namespace\f182(($l2 + 280) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1245264);
namespace\f189(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF, 1088425, 0, 7, 0);
$l10 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 272, $l10);
namespace\__storeI64($l2 + 264, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 256, (namespace\__loadI64($l2 + 72)));
if ((((namespace\__loadI328U($l2 + 280)) < 2))) { goto B62; }
namespace\f178(($l2 + 280) & 0xFFFFFFFF);
B62:
F190::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 456, $l11);
namespace\__storeI64($l2 + 448, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l2 + 440, (namespace\__loadI64($l2 + 48)));
if ((($l10 < 1))) { goto B76; }
namespace\f64(($l2 + 256) & 0xFFFFFFFF);
B76:
namespace\f182(($l2 + 200) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 1234272);
$l7 = (F233::run(($l2 + 200) & 0xFFFFFFFF, 1.0));
if ((((namespace\__loadI328U($l2 + 200)) < 2))) { goto B84; }
namespace\f178(($l2 + 200) & 0xFFFFFFFF);
B84:
namespace\__store24($l2 + 416, 0, 14, 1090417);
F208::run(($l2 + 24) & 0xFFFFFFFF, $l9);
$l10 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 192, $l10);
namespace\__storeI64($l2 + 184, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 24)));
namespace\f191(($l2 + 176) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
if ((($l10 < 1))) { goto B103; }
namespace\f64(($l2 + 176) & 0xFFFFFFFF);
B103:
namespace\f186(($l2 + 416) & 0xFFFFFFFF, 1090489, 14, 58723347);
namespace\f191(($l2 + 440) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B110; }
namespace\f64(($l2 + 440) & 0xFFFFFFFF);
B110:
namespace\f186(($l2 + 416) & 0xFFFFFFFF, 1091186, 1, 58723347);
namespace\f187($l0, ($l2 + 416) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 432)) < 1))) { goto B117; }
namespace\f64(($l2 + 416) & 0xFFFFFFFF);
B117:
if (((((int)(($l7 < (0.9999)))) === 0))) { goto B123; }
namespace\__store24($l2 + 392, 0, 15, 1090155);
F208::run($l2, $l7);
$l10 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 168, $l10);
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2)));
namespace\f191(($l2 + 152) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
if ((($l10 < 1))) { goto B139; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B139:
namespace\f186(($l2 + 392) & 0xFFFFFFFF, 1091186, 1, 58723347);
namespace\f187($l0, ($l2 + 392) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 408)) < 1))) { goto B123; }
namespace\f64(($l2 + 392) & 0xFFFFFFFF);
B123:
namespace\f187($l0, 1244832);
goto B38;
B39:
if ((($l8 < 2))) { goto B37; }
B38:
namespace\f178(($l2 + 96) & 0xFFFFFFFF);
B37:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B14:
$__bloodpdfEngineG0 = ($l2 + 464) & 0xFFFFFFFF;
}
}
