<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F19 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l2 = 0;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { goto B19; }
if (($l0)) { goto B22; }
$s0 = (F3::run($l1, 16));
return $s0;
B22:
$l3 = (F11::run($l0));
if ((($l3 === 0))) { goto B35; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = $l4 & 4294967280;
$l6 = ($l5 + 4294967288) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B31; }
if ((($l1 > 2147483631))) { goto B19; }
$l7 = $l4 & 3;
$l8 = (($l1 + 23) & 0xFFFFFFFF) & 4294967280;
if ((($l1 > $l6))) { goto B51; }
$l1 = ($l5 - $l8) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B18; }
namespace\__storeI32($l3, $l7 | $l8);
$l2 = ($l3 + $l8) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = namespace\__loadI32(0 + 1293444);
if ((($l3 >= $t10))) { goto B59; }
$l6 = (namespace\__loadI32($l3));
if (($l6 & 1)) { goto B59; }
$l6 = $l6 & 4294967280;
F7::run($l3, $l6);
$l1 = ($l6 + $l1) & 0xFFFFFFFF;
B59:
F8::run($l2, $l1);
goto B18;
B51:
$l9 = 0;
$l10 = ($l5 + $l3) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32(0 + 1293444));
if ((($l10 >= $l11))) { goto B76; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l9 = ($l9 & 1) ? 0 : ($l9 & 4294967280);
B76:
$l5 = ($l9 + $l5) & 0xFFFFFFFF;
if ((($l5 < $l8))) { goto B87; }
F7::run($l10, $l9);
if ((($l5 === $l8))) { goto B92; }
namespace\__storeI32($l3, $l7 | $l8);
F8::run(($l3 + $l8) & 0xFFFFFFFF, ($l5 - $l8) & 0xFFFFFFFF);
goto B18;
B92:
namespace\__storeI32($l3, $l8 | $l7);
$l1 = ($l8 + $l3) & 0xFFFFFFFF;
$t19 = namespace\__loadI32(0 + 1293444);
if ((($l1 !== $t19))) { goto B100; }
namespace\__storeI32(0 + 1293448, 0);
goto B18;
B100:
namespace\__storeI32($l1, (namespace\__loadI32($l1)) | 2);
goto B18;
B87:
$l12 = ($l5 + $l3) & 0xFFFFFFFF;
$l13 = $l4 & 2;
if (($l13)) { goto B113; }
$l14 = (namespace\__loadI32((($l3 + 4294967292) & 0xFFFFFFFF)));
$l4 = ($l3 - $l14) & 0xFFFFFFFF;
$l15 = ($l14 + $l5) & 0xFFFFFFFF;
if ((((($l8 - $l5) & 0xFFFFFFFF) < ($l6 >> (1 & 31))))) { goto B121; }
if ((($l15 >= $l8))) { goto B33; }
B121:
if ((($l12 !== $l11))) { goto B127; }
$l5 = (int)(($l15 >= $l8));
goto B34;
B127:
if ((($l15 < $l8))) { goto B31; }
$l5 = (F3::run($l1, 16));
if (($l5)) { goto B30; }
goto B33;
B113:
$l5 = 0;
$l15 = 0;
$l14 = 0;
$l4 = 0;
if ((($l12 === $l11))) { goto B34; }
goto B31;
B35:
F12::run(1098064);
namespace\__trap();
B34:
$l16 = $l8;
$l17 = (\is_int($v64 = $l3 + $l16) ? $v64 : namespace\__add64($l3, $l16));
if (((F6::run($l17)) & 1)) { goto B32; }
if (($l5)) { goto B33; }
if (($l13)) { goto B31; }
$l17 = (\is_int($v64 = $l4 + $l16) ? $v64 : namespace\__add64($l4, $l16));
if (((((F6::run($l17)) & 1) === 0))) { goto B31; }
namespace\__storeI6432(0 + 1293444, $l17);
$l15 = $l8;
B33:
F7::run($l4, $l14);
if ((($l9 === 0))) { goto B169; }
F7::run($l10, $l9);
B169:
namespace\__storeI64($l3, 0);
$l2 = ($l4 + 8) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B176; }
namespace\__copy($__bloodpdfEngineM, $l2, $l0, $l6);
B176:
namespace\__storeI32($l4 + 4, 1110589772);
namespace\__storeI32($l4, $l8 | 3);
if ((($l15 === $l8))) { goto B183; }
F8::run(($l4 + $l8) & 0xFFFFFFFF, ($l15 - $l8) & 0xFFFFFFFF);
goto B19;
B183:
$l1 = ($l8 + $l4) & 0xFFFFFFFF;
$t40 = namespace\__loadI32(0 + 1293444);
if ((($l1 !== $t40))) { goto B189; }
namespace\__storeI32(0 + 1293448, 0);
$s0 = $l2;
return $s0;
B189:
namespace\__storeI32($l1, (namespace\__loadI32($l1)) | 2);
$s0 = $l2;
return $s0;
B32:
namespace\__storeI6432(0 + 1293444, $l17);
namespace\__storeI32(0 + 1293448, 0);
namespace\__storeI32($l3, $l7 | $l8);
goto B18;
B31:
$l5 = (F3::run($l1, 16));
if ((($l5 === 0))) { goto B19; }
if ((($l1 === 0))) { goto B29; }
B30:
$l1 = (($l6 < $l1)) ? $l6 : $l1;
if ((($l1 === 0))) { goto B29; }
namespace\__copy($__bloodpdfEngineM, $l5, $l0, $l1);
B29:
F10::run($l0);
$s0 = $l5;
return $s0;
B19:
$s0 = $l2;
return $s0;
B18:
return $l0;
}
}
