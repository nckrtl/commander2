export default {
    DataResourceType: {
        SERVER: "server",
        WEBSITE: "website",
    },
    Input: {
        TEXT: "text",
        NUMBER: "number",
        SELECT: "select",
        RANGE: "range",
        CHECKBOX: "checkbox",
    },
    NetworkProtocol: {
        TCP: "tcp",
        UDP: "udp",
    },
    PropertySourceType: {
        MANUAL: "manual",
        DATA_PROVIDER: "data_provider",
    },
    RequestType: {
        GET: "GET",
        POST: "POST",
        PUT: "PUT",
        PATCH: "PATCH",
        DELETE: "DELETE",
    },
    ResourcePropertyType: {
        TEXT: "text",
        NUMBER: "number",
        BOOLEAN: "boolean",
        GROUP: "group",
        RELATIONSHIP: "relationship",
    },
    ServerStatus: {
        RUNNING: "running",
        STOPPED: "stopped",
        MAINTENANCE: "maintenance",
        PROVISIONING: "provisioning",
    },
    UrlParameterType: {
        URL: "url",
        QUERY: "query",
    },
    UrlParameterValueFormat: {
        ISO8601: "iso8601",
    },
    UrlParameterValueType: {
        TEXT: "text",
        NUMBER: "number",
        DATETIME: "datetime",
    },
    WebsiteStatus: {
        ONLINE: "online",
        OFFLINE: "offline",
    },
};