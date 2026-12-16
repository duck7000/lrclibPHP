<?php

declare(strict_types=1);

#############################################################################
# lrclibPHP                                     ed (github user: duck7000)  #
# written by ed (github user: duck7000)                                     #
# ------------------------------------------------------------------------- #
# This program is free software; you can redistribute and/or modify it      #
# under the terms of the GNU General Public License (see doc/LICENSE)       #
#############################################################################

namespace Lyric;

/**
 * Configuration class for lrclibPHP
 * @author ed (github user: duck7000)
 */
class Config
{

    /**
     * Default userAgent to use in request, must be something that identifys program
     * @var string
     */
    public string $userAgent = 'programName V1.0 (www.example.com)';
    
    /**
     * Base API url
     * @var string
     */
    public string $baseApiUrl = 'https://lrclib.net/api';

    /**
     * Uncensor lyric text in Title class fetchData()
     * @var bool
     * Default: true
     */
    public bool $uncensor = true;

    /**
     * Include api search if exaxt api match fails in Title class fetchData()
     * This setting is to include the possibilty to include the search part of the external API
     * Warning: if this is set to true it will increase search time drasticly
     * @var bool
     * Default: true
     */
    public bool $apiSearch = true;

    /**
     * Throw Exception if something goes wrong with the api call
     * True: throws Exception, false: returns empty object
     * @var bool
     */
    public bool $throwHttpExceptions = false;

}
