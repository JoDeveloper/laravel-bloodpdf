<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F961 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI32($l10));
$l14 = ($l13 + 8) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l10 + 8));
$l16 = (namespace\__loadF64($l2 + 16));
$l17 = (namespace\__loadF64($l2));
$l18 = (namespace\__loadF64($l1 + 24));
$l19 = (namespace\__loadF64($l2 + 8));
$l20 = (namespace\__loadF64($l2 + 24));
$l21 = (namespace\__loadF64($l1 + 16));
$l22 = 0;
$l23 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l14 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l22))) { goto B33; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l24 = (namespace\__loadF64($l2));
$l25 = ($l2 + 40) & 0xFFFFFFFF;
$l2 = $l25;
if ((($l23 > $l24))) { continue 1; }
$l2 = $l25;
if ((($l24 != $l24))) { continue 1; }
break;
}
$l23 = (($l23 == $l24)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l24;
continue 1;
B33:
break;
}
$l26 = ($l18 + $l17) + $l16;
$l24 = $l21 + $l20;
$l27 = (($l15 === 0)) ? 1299072 : $l13;
$l16 = (F962::run($l27, $l15, $l4, $l9));
if ((($l16 > $l23))) { goto B57; }
if ((($l23 != $l23))) { goto B57; }
if ((($l16 == $l23))) { goto B65; }
$l16 = $l23;
goto B57;
B65:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B57:
$l18 = $l24 + $l19;
$l28 = (($l26 < (1.0))) ? (1.0) : ((($l26 != $l26)) ? (1.0) : $l26);
$l14 = ($l13 + 24) & 0xFFFFFFFF;
$l29 = $l5 + $l6;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l16;
if ((($l13 === 32))) { goto B78; }
F963::run(($l12 + 8) & 0xFFFFFFFF, $l27, $l15, $l5, $l6, $l9, $l9 + $l28);
$l23 = (namespace\__loadF64($l12 + 16));
$l24 = (namespace\__loadF64($l12 + 8));
if ((((($l23 - $l24) + (0.5)) >= $l18))) { goto B86; }
if ((($l24 != $l5))) { goto B85; }
if ((($l23 != $l29))) { goto B85; }
B86:
if (((($l3 & 255) !== 1))) { goto B98; }
$l5 = $l20 + $l24;
goto B78;
B98:
$l5 = ($l23 - $l19) - $l21;
goto B78;
B85:
$l23 = $l9 + (0.1);
$l16 = $l9 + (1000000000.0);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l14 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l22))) { goto B113; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l25 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l2));
$l2 = ($l2 + 40) & 0xFFFFFFFF;
$t25 = namespace\__loadF64($l25);
$l24 = $l24 + $t25;
if (((((int)(($l24 > $l23))) === 0))) { continue 1; }
break;
}
if ((($l16 < $l24))) { continue 1; }
if ((($l24 != $l24))) { continue 1; }
$l16 = (($l16 == $l24)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l24;
continue 1;
B113:
break;
}
$l13 = ($l13 + 1) & 0xFFFFFFFF;
if (((((int)(($l16 > ($l9 + (100000000.0))))) === 0))) { continue 1; }
break;
}
if (((($l3 & 255) !== 1))) { goto B143; }
$l5 = $l5 + $l20;
goto B78;
B143:
$l5 = ($l29 - $l19) - $l21;
B78:
$t31 = namespace\__loadF64($l1);
$t32 = namespace\__loadF64($l1 + 8);
F113::run($l0, $l1, $l5 - $t31, ($l17 + $l9) - $t32);
namespace\__storeI328($l12 + 56, $l3);
namespace\__storeF64($l12 + 48, $l26);
namespace\__storeF64($l12 + 40, $l18);
namespace\__storeF64($l12 + 32, (namespace\__loadF64($l1 + 8)) - $l17);
namespace\__storeF64($l12 + 24, (namespace\__loadF64($l1)) - $l20);
F964::run($l10, ($l12 + 24) & 0xFFFFFFFF);
F923::run($l0, $l1, $l6, $l7, $l8);
namespace\f114($l11, $l1);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
