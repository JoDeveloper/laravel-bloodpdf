<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2095 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 120) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l2 + 160, $l3);
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 120)));
F884::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 112));
$l5 = (namespace\__loadI64($l2 + 104));
$l6 = (namespace\__loadI32($l2 + 100));
$l1 = (namespace\__loadI32($l2 + 96));
if ((($l3 < 1))) { goto B29; }
namespace\f64(($l2 + 144) & 0xFFFFFFFF);
B29:
namespace\__storeI32($l2 + 268, $l6);
namespace\__storeI64($l2 + 280, $l4);
namespace\__storeI64($l2 + 272, $l5);
namespace\__storeI32($l2 + 264, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l2 + 264) & 0xFFFFFFFF) : $l1;
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l3 = (\is_int($v64 = $l5 + -3) ? $v64 : namespace\__add64($l5, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B41; }
$t9 = ($l3 & 0xFFFFFFFF);
if ($t9 === 0) { goto B47; } elseif ($t9 === 1) { goto B46; } else { goto B47; }
B47:
if (((namespace\f21($l1, 1060238, 3)))) { goto B41; }
$l7 = 1;
$l3 = 8589934593;
if ((($l4 < 1))) { goto B40; }
namespace\f64(($l2 + 264) & 0xFFFFFFFF);
goto B40;
B46:
if ((((namespace\__loadI32($l1)) !== 1852143205))) { goto B41; }
$l7 = 0;
$l3 = 8589934593;
if ((($l4 < 1))) { goto B40; }
namespace\f64(($l2 + 264) & 0xFFFFFFFF);
goto B40;
B41:
namespace\__zero24($l2 + 240);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B74; }
$l6 = (namespace\__loadI328U($l1));
if ((($l6 > 32))) { goto B80; }
if (((((namespace\__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1)) { goto B79; }
B80:
namespace\f99(($l2 + 240) & 0xFFFFFFFF, $l6);
B79:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B74:
if ((($l4 < 1))) { goto B95; }
namespace\f64(($l2 + 264) & 0xFFFFFFFF);
B95:
$l8 = (namespace\__loadI32($l2 + 240));
$l5 = (namespace\__loadI64($l2 + 248));
F698::run(($l2 + 72) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $l8, $l5);
$l5 = (namespace\__loadI64($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 80));
$l1 = (namespace\__loadI32($l2 + 76));
$l6 = (namespace\__loadI32($l2 + 72));
if ((((namespace\__loadI64($l2 + 256)) === 0))) { goto B113; }
namespace\f85($l8);
B113:
namespace\__storeI32($l2 + 220, $l1);
namespace\__storeI32($l2 + 216, $l6);
namespace\__storeI64($l2 + 232, $l5);
namespace\__storeI64($l2 + 224, $l4);
$l3 = 0;
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4) !== 0))) { goto B125; }
$l7 = 0;
if ((($l5 < 1))) { goto B40; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
goto B124;
B125:
F1081::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 1228952);
if ((((namespace\__loadI64($l2 + 56)) !== 0))) { goto B144; }
$l3 = (namespace\__loadI64($l2 + 64));
namespace\f67(($l2 + 32) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
$l5 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 208, $l5);
$l4 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 200, $l4);
namespace\__storeI32($l2 + 196, (namespace\__loadI32($l2 + 36)));
$l1 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 192, $l1);
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4;
if ((((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B141; }
$t39 = ($l4 & 0xFFFFFFFF);
if ($t39 === 0) { goto B142; } elseif ($t39 === 1) { goto B143; } else { goto B142; }
B144:
$l5 = (F1029::run(($l2 + 216) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B170; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B170:
$l3 = 0;
$l7 = 0;
if (((($l5 & 255) !== 1))) { goto B40; }
$l7 = (($l5 >> 32) & 4294967295);
$l3 = 1;
goto B40;
B143:
$t45 = ((namespace\__loadI328U(((($l5 < -6917529027641081856)) ? (($l2 + 192) & 0xFFFFFFFF) : $l1))) + 4294967253) & 0xFFFFFFFF;
if ($t45 === 0) { goto B142; } elseif ($t45 === 1) { goto B141; } elseif ($t45 === 2) { goto B140; } else { goto B141; }
B142:
$l9 = 4294967297;
if ((($l5 < 1))) { goto B139; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
goto B139;
B141:
$l4 = (F1029::run(($l2 + 192) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B196; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
B196:
if (((($l4 & 255) !== 1))) { goto B138; }
$l9 = $l4 & -4294967295;
goto B139;
B140:
$l9 = -4294967295;
if ((($l5 < 1))) { goto B139; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
B139:
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((($l5 === 0))) { goto B135; }
$l4 = (namespace\__loadI64($l2 + 232));
$t53 = namespace\__loadI64($l2 + 224);
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l5, (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t53);
$l5 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 184, $l5);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 176, $l4);
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l2 + 8)));
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B226; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B226:
if (((((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4) === 0))) === 0))) { goto B137; }
$l7 = 0;
if ((($l5 < 1))) { goto B136; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
goto B136;
B138:
$l3 = 0;
$l7 = 0;
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B40; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
goto B124;
B137:
$l4 = (F1029::run(($l2 + 168) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B250; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B250:
$l3 = 0;
$l7 = 0;
if (((($l4 & 255) !== 1))) { goto B40; }
$l7 = (($l4 >> 32) & 4294967295);
B136:
$l3 = $l9;
goto B40;
B135:
namespace\f45(2112773142, 102);
namespace\__trap();
B124:
$l3 = 0;
$l7 = 0;
B40:
namespace\__storeI64($l0, $l3);
namespace\__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l2 + 288) & 0xFFFFFFFF;
}
}
