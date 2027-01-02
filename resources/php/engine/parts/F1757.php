<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1757 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI328U((($l1 + 1488) & 0xFFFFFFFF)));
if ((($l9 === 2))) { goto B7; }
$l10 = $l2;
if ((($l9 !== 3))) { goto B6; }
$l10 = $l2;
if ((((namespace\__loadF64((($l1 + 1480) & 0xFFFFFFFF))) == (0.0)))) { goto B6; }
B7:
$l10 = $l2;
$t5 = namespace\__loadI328U((($l1 + 3061) & 0xFFFFFFFF));
$t6 = namespace\f245(($l1 + 1472) & 0xFFFFFFFF, 0.0);
$l11 = (F563::run($t5, $t6, $l3, $l4, $l5, $l6));
if ((($l2 < $l11))) { goto B6; }
$l10 = $l2;
if ((($l11 != $l11))) { goto B6; }
if ((($l2 == $l11))) { goto B30; }
$l10 = $l11;
goto B6;
B30:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B6:
$l9 = (namespace\__loadI328U((($l1 + 1560) & 0xFFFFFFFF)));
if ((($l9 === 2))) { goto B39; }
if ((($l9 !== 3))) { goto B38; }
if ((((namespace\__loadF64((($l1 + 1552) & 0xFFFFFFFF))) == (0.0)))) { goto B38; }
B39:
$t16 = namespace\__loadI328U((($l1 + 3061) & 0xFFFFFFFF));
$t17 = namespace\f245(($l1 + 1544) & 0xFFFFFFFF, 0.0);
$l11 = (F563::run($t16, $t17, $l3, $l4, $l5, $l6));
if ((($l10 < $l11))) { goto B38; }
if ((($l11 != $l11))) { goto B38; }
if ((($l10 == $l11))) { goto B58; }
$l10 = $l11;
goto B38;
B58:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B38:
namespace\f562($l8, ($l1 + 1520) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI64($l8)) !== 1))) { goto B67; }
$t24 = namespace\__loadI328U((($l1 + 3061) & 0xFFFFFFFF));
$t25 = namespace\__loadI64($l8 + 8);
$l6 = (F563::run($t24, \unpack('e', \pack('q', $t25))[1], $l3, $l4, $l5, $l6));
if ((($l10 > $l6))) { goto B67; }
if ((($l6 != $l6))) { goto B67; }
if ((($l10 == $l6))) { goto B79; }
$l10 = $l6;
goto B67;
B79:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B67:
if ((($l2 > $l10))) { goto B88; }
if ((($l10 != $l10))) { goto B88; }
$l6 = $l10;
if ((($l2 != $l10))) { goto B87; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B87;
B88:
$l6 = $l2;
B87:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l10 = $l7 + $l10;
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeF64($l0 + 8, $l7 + $l6);
namespace\__storeF64($l0, $l10);
$__bloodpdfEngineG0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
