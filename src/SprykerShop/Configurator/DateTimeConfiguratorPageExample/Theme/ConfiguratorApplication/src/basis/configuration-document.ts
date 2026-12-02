import { ConfigurableProductBasisConfigurationVersion1 } from './basis-v1.types';

export type Basis = ConfigurableProductBasisConfigurationVersion1;

export type Selection = Record<string, string>;

export const CONFIGURATION_DOCUMENT_VERSION = '1.0';

export interface ConfigurationDocument {
    documentVersion: string;
    basisHash: string | null;
    basis: Basis;
    selection: Selection;
}

export type ParsedConfiguration =
    | { kind: 'document'; document: ConfigurationDocument }
    | { kind: 'basis'; basis: Basis }
    | { kind: 'static'; selection: Record<string, string> }
    | { kind: 'invalid' };

const KEY_DOCUMENT_VERSION = 'documentVersion';
const KEY_SCHEMA_VERSION = 'schemaVersion';

export function parseConfiguration(configuration: string | null | undefined): ParsedConfiguration {
    const decodedConfiguration = decodeObject(configuration);

    if (KEY_DOCUMENT_VERSION in decodedConfiguration) {
        if (isConfigurationDocument(decodedConfiguration)) {
            return { kind: 'document', document: decodedConfiguration };
        }

        console.error('The configuration of the configurator request is not a valid configuration document.');

        return { kind: 'invalid' };
    }

    if (KEY_SCHEMA_VERSION in decodedConfiguration) {
        if (isBasis(decodedConfiguration)) {
            return { kind: 'basis', basis: decodedConfiguration };
        }

        console.error('The configuration of the configurator request is not a valid basis.');

        return { kind: 'invalid' };
    }

    return { kind: 'static', selection: decodedConfiguration as Record<string, string> };
}

export function createConfigurationDocument(
    basis: Basis,
    basisHash: string | null,
    selection: Selection,
): ConfigurationDocument {
    return { documentVersion: CONFIGURATION_DOCUMENT_VERSION, basisHash, basis, selection };
}

export function createConfigurationDocumentSerializer(
    basis: Basis,
    basisHash: string | null,
): (selection: Selection) => string {
    const prefix = JSON.stringify(createConfigurationDocument(basis, basisHash, {})).slice(0, -'{}}'.length);

    return (selection) => `${prefix}${JSON.stringify(selection)}}`;
}

function decodeObject(configuration: string | null | undefined): Record<string, unknown> {
    if (!configuration) {
        return {};
    }

    try {
        const decodedConfiguration: unknown = JSON.parse(configuration);

        if (isObject(decodedConfiguration)) {
            return decodedConfiguration;
        }

        console.error('The configuration of the configurator request is not a JSON object.', decodedConfiguration);
    } catch (error) {
        console.error('The configuration of the configurator request is not valid JSON.', error);
    }

    return {};
}

function isConfigurationDocument(
    value: Record<string, unknown>,
): value is Record<string, unknown> & ConfigurationDocument {
    return isObject(value['basis']) && isBasis(value['basis']) && isObject(value['selection']);
}

function isBasis(value: Record<string, unknown>): value is Record<string, unknown> & Basis {
    return KEY_SCHEMA_VERSION in value && Array.isArray(value['groups']) && value['groups'].length > 0;
}

function isObject(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null && !Array.isArray(value);
}
