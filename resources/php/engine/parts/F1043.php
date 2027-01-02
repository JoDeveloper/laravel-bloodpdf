<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1043 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 48, (namespace\__loadI64($l0 + 1368)));
namespace\__storeI64($l6 + 40, (namespace\__loadI64($l0 + 1360)));
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l0 + 1352)));
F2480::run(($l6 + 32) & 0xFFFFFFFF);
$l7 = ($l6 + 360) & 0xFFFFFFFF;
$l8 = ($l6 + 328) & 0xFFFFFFFF;
$l9 = ($l6 + 264) & 0xFFFFFFFF;
$l10 = \unpack('q', \pack('e', $l1))[1];
$l11 = \unpack('q', \pack('e', $l2))[1];
$l12 = (namespace\__loadI32($l6 + 32));
$l13 = (namespace\__loadI64($l6 + 40));
$l14 = $l13;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B53; }
$l16 = ($l12 + $l15) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l16);
$l17 = (namespace\__loadI64((($l16 + 16) & 0xFFFFFFFF)));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? $l16 : $t6;
$l20 = 1;
$t8 = namespace\__loadI64((($l16 + 8) & 0xFFFFFFFF));
$l17 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t8;
$l21 = (\is_int($v64 = $l17 + -6) ? $v64 : namespace\__add64($l17, -6));
if ((!((4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B63; }
if ((($l17 === 3))) { goto B50; }
goto B47;
B63:
$l17 = $l10;
$t11 = ($l21 & 0xFFFFFFFF);
if ($t11 === 0) { goto B52; } elseif ($t11 === 1) { goto B46; } elseif ($t11 === 2) { goto B46; } elseif ($t11 === 3) { goto B46; } elseif ($t11 === 4) { goto B51; } else { goto B52; }
B53:
$t12 = namespace\__loadI64($l6 + 48);
F965::run($l12, $l13, $t12);
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
return;
B52:
$t13 = namespace\__loadI6432U((($l19 + 2) & 0xFFFFFFFF));
$t14 = namespace\__loadI6432U($l19);
$l17 = ($t13 << (32 & 63)) | $t14;
if ((($l17 === 7885649516067843938))) { goto B82; }
if ((($l17 !== 8388068008381736296))) { goto B47; }
B82:
$l17 = $l11;
if ((($l2 < (0.0)))) { goto B48; }
goto B46;
B51:
$l17 = $l10;
$l18 = (namespace\__loadI328U((($l19 + 1) & 0xFFFFFFFF)));
$t19 = ($l18 + 4294967191) & 0xFFFFFFFF;
if ($t19 === 0) { goto B97; } elseif ($t19 === 1) { goto B46; } elseif ($t19 === 2) { goto B46; } elseif ($t19 === 3) { goto B49; } else { goto B98; }
B98:
if ((($l18 !== 97))) { goto B47; }
$l19 = (namespace\f21($l19, 1051861, 10));
$l17 = ($l19) ? $l10 : $l11;
if (($l19)) { goto B46; }
if ((($l2 < (0.0)))) { goto B48; }
goto B46;
B97:
$l19 = (namespace\f21($l19, 1051872, 10));
$l17 = ($l19) ? $l10 : $l11;
if (($l19)) { goto B46; }
if (((((int)(($l2 < (0.0)))) === 0))) { goto B46; }
goto B48;
B50:
$t27 = namespace\__loadI6416U($l19);
$t28 = namespace\__loadI648U((($l19 + 2) & 0xFFFFFFFF));
$l19 = (int)((($t27 | ($t28 << (16 & 63))) !== 7368564));
$l17 = ($l19) ? $l10 : $l11;
if (($l19)) { goto B46; }
if ((($l2 < (0.0)))) { goto B48; }
goto B46;
B49:
$t31 = namespace\f21($l19, 1053191, 10);
$l19 = $l3 & ((int)(($t31 === 0)));
if (((((int)(($l2 < (0.0)))) === 0))) { goto B136; }
if (($l19)) { goto B48; }
B136:
$l17 = \unpack('q', \pack('e', (($l19) ? $l2 : $l1)))[1];
goto B46;
B48:
$l20 = 0;
$l17 = 0;
goto B46;
B47:
$l17 = $l10;
B46:
namespace\f65(($l6 + 8) & 0xFFFFFFFF, ($l16 + 24) & 0xFFFFFFFF);
$l22 = (namespace\__loadF64((($l16 + 72) & 0xFFFFFFFF)));
$l23 = (namespace\__loadF64((($l16 + 64) & 0xFFFFFFFF)));
$l24 = (namespace\__loadF64((($l16 + 56) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l16 + 48) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI64($l6 + 24));
$l26 = (namespace\__loadI64($l6 + 16));
$l27 = (namespace\__loadI64($l6 + 8));
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l7 + 13, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l8, 0);
namespace\__storeI64($l8 + 8, 0);
namespace\__storeF64($l6 + 296, $l25);
namespace\__storeF64($l6 + 288, (namespace\__loadF64($l0 + 2832)));
namespace\__storeF64($l6 + 304, $l4);
namespace\__storeF64($l6 + 312, $l5);
namespace\__storeF64($l6 + 320, $l24);
namespace\__storeI328($l6 + 112, 0);
namespace\__storeI328($l6 + 200, 0);
namespace\__storeI64($l6 + 224, $l27);
namespace\__storeI64($l6 + 232, $l26);
namespace\__storeI64($l6 + 240, $l21);
namespace\__storeI64($l6 + 248, $l20);
namespace\__storeI64($l6 + 256, $l17);
namespace\__storeF64($l6 + 344, $l23);
namespace\__storeF64($l6 + 352, $l22);
F1832::run(($l6 + 80) & 0xFFFFFFFF, ($l6 + 112) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l6 + 80)) !== 1))) { goto B191; }
$l22 = (namespace\__loadF64($l6 + 88));
$l17 = (namespace\__loadI64($l6 + 240));
$l20 = (namespace\__loadI64($l6 + 232));
$l21 = (namespace\__loadI64($l6 + 280));
F1833::run(($l6 + 112) & 0xFFFFFFFF);
if ((($l21 !== ((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l20)))) { goto B190; }
namespace\__storeI328($l6 + 72, 1);
namespace\__storeI64($l6 + 64, 0);
namespace\__storeF64($l6 + 56, $l22);
F2050::run($l0, $l16, ($l6 + 56) & 0xFFFFFFFF);
goto B190;
B191:
F1833::run(($l6 + 112) & 0xFFFFFFFF);
B190:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l15 = ($l15 + 80) & 0xFFFFFFFF;
continue 1;
}
}
}
