<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1897 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadF64($l0 + 24));
$t1 = namespace\__loadF64($l1 + 24);
$l6 = $l2 + $t1;
if ((($l5 > $l6))) { goto B8; }
if ((($l6 != $l6))) { goto B8; }
if ((($l5 == $l6))) { goto B17; }
$l5 = $l6;
goto B8;
B17:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B8:
namespace\__storeF64($l0 + 24, $l5);
$l5 = (namespace\__loadF64($l0 + 32));
$l6 = (namespace\__loadF64($l1 + 32)) - $l3;
if ((($l5 > $l6))) { goto B26; }
if ((($l6 != $l6))) { goto B26; }
if ((($l5 == $l6))) { goto B35; }
$l5 = $l6;
goto B26;
B35:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B26:
namespace\__storeF64($l0 + 32, $l5);
$l5 = (namespace\__loadF64($l0 + 40));
$t11 = namespace\__loadF64($l1 + 40);
$l6 = $l3 + $t11;
if ((($l5 > $l6))) { goto B44; }
if ((($l6 != $l6))) { goto B44; }
if ((($l5 == $l6))) { goto B53; }
$l5 = $l6;
goto B44;
B53:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B44:
namespace\__storeF64($l0 + 40, $l5);
$l7 = (namespace\__loadI32($l1));
$l8 = (namespace\__loadI64($l1 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B66; }
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8)));
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l4 + 24, $l9);
$t21 = namespace\__loadF64((($l7 + 32) & 0xFFFFFFFF));
$l6 = $l3 + $t21;
$t22 = namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF));
$l5 = $l2 + $t22;
if ((($l9 > 0))) { goto B83; }
if ((($l9 !== -5764607523034234880))) { goto B82; }
B83:
namespace\f115(($l4 + 8) & 0xFFFFFFFF);
B82:
namespace\__storeF64($l4 + 40, $l6);
namespace\__storeF64($l4 + 32, $l5);
namespace\__storeI328($l4 + 72, (namespace\__loadI328U((($l7 + 64) & 0xFFFFFFFF))));
namespace\__storeF64($l4 + 64, (namespace\__loadF64((($l7 + 56) & 0xFFFFFFFF))));
namespace\__storeF64($l4 + 56, (namespace\__loadF64((($l7 + 48) & 0xFFFFFFFF))));
namespace\__storeF64($l4 + 48, (namespace\__loadF64((($l7 + 40) & 0xFFFFFFFF))));
$t29 = namespace\f69($l0, 72, 1505690587);
namespace\__copy($__bloodpdfEngineM, $t29, ($l4 + 8) & 0xFFFFFFFF, 72);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 72) & 0xFFFFFFFF;
continue 1;
}
B66:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
